<?php

namespace App\Http\Controllers;


use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Penalty;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
//ini adalah controller untuk meminjam dan mengembalikan buku, serta melihat riwayat peminjaman.

class BorrowingController extends Controller
{
    public function history()
    {
        $user = Auth::user();
        $borrowings = Borrowing::where('user_id', $user->id)
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('borrowing.history', ['borrowings' => $borrowings]);
    }

    public function borrow(Request $request, Book $book)
    {
        $user = Auth::user();

        // Validasi ketersediaan buku
        if ($book->available_quantity <= 0) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Cek apakah user sudah meminjam buku yang sama dan belum mengembalikan
        $existingBorrow = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'active')
            ->first();

        if ($existingBorrow) {
            return back()->with('error', 'Anda sudah meminjam buku ini dan belum mengembalikannya.');
        }

        // Buat record peminjaman
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => Carbon::now()->toDateString(),
            'due_date' => Carbon::now()->addDays(14)->toDateString(),
            'status' => 'active',
        ]);

        // Update ketersediaan buku
        $book->decrement('available_quantity');

        return back()->with('success', 'Buku berhasil dipinjam. Batas pengembalian: ' . $borrowing->due_date);
    }

    public function return(Request $request, Borrowing $borrowing)
    {
        // Cek kepemilikan
        if ($borrowing->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        // Cek status
        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $returnDate = Carbon::now()->startOfDay();
        $dueDate = Carbon::parse($borrowing->due_date)->startOfDay();

        // Telat jika tanggal kembali melewati due date.
        // Definisi sesuai kebutuhan harian biasa:
        // - jika due_date besok => telat 0
        // - jika due_date kemarin => telat 1
        $daysOverdue = 0;
        if ($returnDate->isAfter($dueDate)) {
            // beda hari (tanggal kembali - due date)
            $daysOverdue = $dueDate->diffInDays($returnDate);
        }

        // Jika terlambat, buat penalty (tarif ringan)
        if ($daysOverdue > 0) {
            // Rp 1000 per hari
            $penaltyAmount = $daysOverdue * 1000;

            // Cek apakah penalty untuk borrowing ini sudah pernah dibuat (hindari dobel)
            $existingPenalty = Penalty::where('borrowing_id', $borrowing->id)->exists();

            if (!$existingPenalty) {
                Penalty::create([
                    'borrowing_id' => $borrowing->id,
                    'user_id' => $borrowing->user_id,
                    'days_overdue' => $daysOverdue,
                    'amount' => $penaltyAmount,
                    'status' => 'unpaid',
                ]);
            }

            $message = "Buku berhasil dikembalikan, tapi terlambat {$daysOverdue} hari. Denda: Rp " . number_format($penaltyAmount, 0, ',', '.');
        } else {
            $message = 'Buku berhasil dikembalikan tepat waktu.';
        }

        // Update peminjaman
        $borrowing->update([
            'return_date' => $returnDate->toDateString(),
            'status' => 'returned',
        ]);

        // Update ketersediaan buku
        $borrowing->book->increment('available_quantity');

        return back()->with('success', $message);
    }
}
