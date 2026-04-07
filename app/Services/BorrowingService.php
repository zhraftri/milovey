<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class BorrowingService
{
    /**
     * Handle the borrowing of a book.
     *
     * @throws Exception
     */
    public function borrow(User $user, Book $book, int $durationDays = 7): Borrowing
    {
        return DB::transaction(function () use ($user, $book, $durationDays) {
            // 1. Validation: Check stock
            if ($book->stok <= 0) {
                throw new Exception("Buku '{$book->judul}' sedang tidak tersedia (Stok Habis).");
            }

            // 2. Create Borrowing record
            $borrowing = Borrowing::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrow_date' => now(),
                'due_date' => now()->addDays($durationDays),
                'status' => 'borrowed',
                'fine' => 0,
            ]);

            // 3. Decrement Book stock
            $book->decrement('stok');

            return $borrowing;
        });
    }

    /**
     * Handle the return of a borrowed book.
     */
    public function returnBook(Borrowing $borrowing): Borrowing
    {
        return DB::transaction(function () use ($borrowing) {
            if ($borrowing->status === 'returned') {
                return $borrowing;
            }

            // 1. Calculate fine if overdue
            $fine = 0;
            if (now()->isAfter($borrowing->due_date)) {
                $daysLate = now()->diffInDays($borrowing->due_date);
                $fine = $daysLate * 1000; // Rp 1.000 per day
            }

            // 2. Update Borrowing record
            $borrowing->update([
                'return_date' => now(),
                'status' => 'returned',
                'fine' => $fine,
            ]);

            // 3. Increment Book stock
            $borrowing->book->increment('stok');

            return $borrowing;
        });
    }
}
