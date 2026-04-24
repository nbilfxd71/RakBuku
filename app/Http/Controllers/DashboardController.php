<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    private function adminDashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalBorrowings = Borrowing::count();
        $overdueBorrowings = Borrowing::where('status', 'overdue')->count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();

        return view('admin.dashboard', [
            'totalBooks' => $totalBooks,
            'totalUsers' => $totalUsers,
            'totalBorrowings' => $totalBorrowings,
            'overdueBorrowings' => $overdueBorrowings,
            'activeBorrowings' => $activeBorrowings,
        ]);
    }

    private function userDashboard()
    {
        $user = Auth::user();
        $myBorrowings = $user->borrowings()->with('book')->latest()->paginate(10);
        $activeBorrowings = $user->borrowings()->where('status', 'borrowed')->count();
        $totalBorrowings = $user->borrowings()->count();

        return view('user.dashboard', [
            'myBorrowings' => $myBorrowings,
            'activeBorrowings' => $activeBorrowings,
            'totalBorrowings' => $totalBorrowings,
        ]);
    }
}

