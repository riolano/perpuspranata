<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Penalty;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalBooks = Book::count();
        $activeBorrowings = Borrowing::where('user_id', $user->id)->where('status', 'active')->count();
        $unpaidPenalties = Penalty::where('user_id', $user->id)->where('status', 'unpaid')->sum('amount');
        $overdueBorrowings = Borrowing::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereRaw('due_date < CURDATE()')
            ->count();

        $recentBorrowings = Borrowing::where('user_id', $user->id)
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'totalBooks' => $totalBooks,
            'activeBorrowings' => $activeBorrowings,
            'unpaidPenalties' => $unpaidPenalties,
            'overdueBorrowings' => $overdueBorrowings,
            'recentBorrowings' => $recentBorrowings,
        ]);
    }
}
