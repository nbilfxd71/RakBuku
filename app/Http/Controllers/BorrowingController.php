<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('book', function ($q) use ($search) {
                      $q->where('title', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->where('status', 'pending');
            } elseif ($request->status === 'approved') {
                $query->where('status', 'approved');
            } elseif ($request->status === 'active') {
                $query->whereIn('status', ['borrowed', 'approved']);
            } elseif ($request->status === 'returned') {
                $query->where('status', 'returned');
            } elseif ($request->status === 'rejected') {
                $query->where('status', 'rejected');
            }
        }

        $borrowings = $query->latest()->paginate(15);

        return view('borrowings.index', ['borrowings' => $borrowings]);
    }

    public function request()
    {
        $books = Book::where('available_quantity', '>', 0)->get();

        return view('borrowings.request', ['books' => $books]);
    }

    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::find($validated['book_id']);

        if ($book->available_quantity <= 0) {
            return back()->with('error', 'Buku tidak tersedia');
        }

        // Check if user already has pending request for this book
        $existingRequest = Borrowing::where('user_id', Auth::id())
            ->where('book_id', $validated['book_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Anda sudah memiliki permintaan peminjaman untuk buku ini yang belum selesai');
        }

        $borrowing = Borrowing::create([
            'user_id' => Auth::id(),
            'book_id' => $validated['book_id'],
            'transaction_code' => Borrowing::generateTransactionCode(),
            'due_date' => $validated['due_date'],
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Permintaan peminjaman berhasil dikirim, menunggu persetujuan admin');
    }

    public function show(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin() && $borrowing->user_id !== Auth::id()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        return view('borrowings.show', ['borrowing' => $borrowing]);
    }

    public function edit(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        return view('borrowings.edit', ['borrowing' => $borrowing]);
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $borrowing->update($validated);

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function return(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin() && $borrowing->user_id !== Auth::id()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Buku sudah dikembalikan');
        }

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Buku belum diambil atau belum boleh dikembalikan');
        }

        if (!$borrowing->borrowed_at) {
            return back()->with('error', 'Data peminjaman tidak lengkap');
        }

        if ($borrowing->borrowed_at->isFuture()) {
            return back()->with('error', 'Tanggal peminjaman tidak valid untuk pengembalian');
        }

        if ($borrowing->returned_at) {
            return back()->with('error', 'Buku sudah dikembalikan');
        }

        // Calculate fine for late return
        $fine = $borrowing->calculateFine();

        $borrowing->update([
            'returned_at' => now(),
            'status' => 'returned',
            'fine' => $fine,
        ]);

        $book = $borrowing->book;
        $book->update([
            'available_quantity' => $book->available_quantity + 1,
        ]);

        $message = 'Buku berhasil dikembalikan';
        if ($fine > 0) {
            $message .= '. Denda: Rp ' . number_format($fine, 0, ',', '.');
        }

        return back()->with('success', $message);
    }

    public function approve(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Permintaan sudah diproses');
        }

        $book = $borrowing->book;
        if ($book->available_quantity <= 0) {
            return back()->with('error', 'Buku tidak tersedia saat ini');
        }

        $borrowing->update([
            'status' => 'approved',
        ]);

        $book->update([
            'available_quantity' => $book->available_quantity - 1,
        ]);

        return back()->with('success', 'Permintaan peminjaman disetujui. Anggota dapat mengambil buku di perpustakaan.');
    }

    public function reject(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Permintaan sudah diproses');
        }

        $borrowing->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Permintaan peminjaman ditolak');
    }

    public function pickup(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin() && $borrowing->user_id !== Auth::id()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Buku belum disetujui untuk dipinjam');
        }

        $borrowing->update([
            'status' => 'borrowed',
            'borrowed_at' => now(),
        ]);

        return back()->with('success', 'Buku berhasil diambil. Selamat membaca!');
    }

    public function destroy(Borrowing $borrowing)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        if ($borrowing->status === 'borrowed') {
            return back()->with('error', 'Tidak dapat menghapus peminjaman yang masih aktif');
        }

        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dihapus');
    }

    public function borrow(Book $book)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('books.index')->with('error', 'Admin tidak dapat meminjam buku');
        }

        if ($book->available_quantity <= 0) {
            return back()->with('error', 'Buku tidak tersedia');
        }

        $existingBorrowing = Borrowing::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->first();

        if ($existingBorrowing) {
            return back()->with('error', 'Anda sudah memiliki permintaan peminjaman untuk buku ini');
        }

        return redirect()->route('borrowings.request', ['book' => $book->id]);
    }
}

