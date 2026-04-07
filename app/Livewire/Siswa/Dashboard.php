<?php

namespace App\Livewire\Siswa;

use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        $activeBorrowings = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->get();

        $historyBorrowings = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'returned')
            ->latest('return_date')
            ->take(5)
            ->get();

        return view('livewire.siswa.dashboard', [
            'user' => $user,
            'activeBorrowings' => $activeBorrowings,
            'historyBorrowings' => $historyBorrowings,
        ])->layout('components.layouts.app');
    }
}
