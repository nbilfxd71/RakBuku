<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                return redirect()->route('dashboard')->with('error', 'Akses ditolak');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->withCount('borrowings')->latest()->paginate(15);

        return view('users.index', ['users' => $users]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string',
            'address' => 'required|string',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'role' => 'user',
        ]);

        return redirect()->route('users.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function show(User $user)
    {
        if ($user->role !== 'user') {
            return redirect()->route('users.index')->with('error', 'Akses ditolak');
        }

        $user->load(['borrowings' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return view('users.show', ['user' => $user]);
    }

    public function edit(User $user)
    {
        if ($user->role !== 'user') {
            return redirect()->route('users.index')->with('error', 'Akses ditolak');
        }

        return view('users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'user') {
            return redirect()->route('users.index')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string',
            'address' => 'required|string',
            'password' => 'nullable|string|min:8',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.show', $user)->with('success', 'Data anggota berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'user') {
            return redirect()->route('users.index')->with('error', 'Akses ditolak');
        }

        // Check if user has active borrowings
        $activeBorrowings = $user->borrowings()->where('status', 'borrowed')->count();
        if ($activeBorrowings > 0) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang masih memiliki peminjaman aktif');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Anggota berhasil dihapus');
    }
}

