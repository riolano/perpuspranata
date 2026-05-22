<?php

namespace App\Http\Controllers;

use App\Models\Penalty;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PenaltyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $penalties = Penalty::where('user_id', $user->id)
            ->with('borrowing.book')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalUnpaid = Penalty::where('user_id', $user->id)
            ->where('status', 'unpaid')
            ->sum('amount');

        return view('penalties.index', [
            'penalties' => $penalties,
            'totalUnpaid' => $totalUnpaid,
        ]);
    }

    public function pay(Request $request, Penalty $penalty)
    {
        // Cek kepemilikan
        if ($penalty->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        // Cek status
        if ($penalty->status === 'paid') {
            return back()->with('error', 'Denda ini sudah lunas.');
        }

        // Update penalty
        $penalty->update([
            'status' => 'paid',
            'paid_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Denda berhasil dilunasi. Terima kasih!');
    }
}
