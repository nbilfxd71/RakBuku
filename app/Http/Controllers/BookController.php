<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('available_quantity', '>', 0);
            }
        }

        $books = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('books.index', [
            'books' => $books,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('books.index')->with('error', 'Akses ditolak');
        }

        $categories = Category::all();
        return view('books.create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('books.index')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'required|unique:books',
            'description' => 'nullable|string',
            'total_quantity' => 'required|integer|min:1',
            'publisher' => 'nullable|string',
            'publication_year' => 'nullable|integer|min:1900',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['available_quantity'] = $validated['total_quantity'];

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books', 'public');
            $validated['image'] = $imagePath;
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $book)
    {
        return view('books.show', ['book' => $book]);
    }

    public function edit(Book $book)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('books.index')->with('error', 'Akses ditolak');
        }

        $categories = Category::all();
        return view('books.edit', ['book' => $book, 'categories' => $categories]);
    }

    public function update(Request $request, Book $book)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('books.index')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'required|unique:books,isbn,' . $book->id,
            'description' => 'nullable|string',
            'total_quantity' => 'required|integer|min:1',
            'publisher' => 'nullable|string',
            'publication_year' => 'nullable|integer|min:1900',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($book->image && Storage::disk('public')->exists($book->image)) {
                Storage::disk('public')->delete($book->image);
            }
            
            $imagePath = $request->file('image')->store('books', 'public');
            $validated['image'] = $imagePath;
        }

        $book->update($validated);

        return redirect()->route('books.show', $book)->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('books.index')->with('error', 'Akses ditolak');
        }

        // Delete image if exists
        if ($book->image && Storage::disk('public')->exists($book->image)) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }
}

