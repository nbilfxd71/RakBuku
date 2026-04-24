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
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('book', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->paginate(15);

        return view('borrowings.index', ['borrowings' => $borrowings]);
    }

    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        $users = User::where('role', 'user')->get();
        $books = Book::where('available_quantity', '>', 0)->get();

        return view('borrowings.create', ['users' => $users, 'books' => $books]);
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('borrowings.index')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::find($validated['book_id']);

        if ($book->available_quantity <= 0) {
            return back()->with('error', 'Buku tidak tersedia');
        }

        $borrowing = Borrowing::create([
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'borrowed_at' => now(),
            'due_date' => $validated['due_date'],
            'status' => 'borrowed',
            'notes' => $validated['notes'],
        ]);

        $book->update([
            'available_quantity' => $book->available_quantity - 1,
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dibuat');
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
            ->where('status', 'borrowed')
            ->first();

        if ($existingBorrowing) {
            return back()->with('error', 'Anda sudah meminjam buku ini');
        }

        $borrowing = Borrowing::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'borrowed',
        ]);

        $book->update([
            'available_quantity' => $book->available_quantity - 1,
        ]);

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Buku berhasil dipinjam selama 7 hari');
    }
}

