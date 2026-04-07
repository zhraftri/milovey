<?php

namespace App\Livewire\Admin\Borrowing;

use App\Models\Borrowing;
use App\Services\BorrowingService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';

    protected $queryString = ['search', 'status'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function returnBook(Borrowing $borrowing, BorrowingService $service)
    {
        try {
            $service->returnBook($borrowing);
            session()->flash('success', "Buku '{$borrowing->book->judul}' berhasil dikembalikan.");
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $borrowings = Borrowing::query()
            ->with(['user', 'book'])
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('nisn', 'like', "%{$this->search}%");
                })->orWhereHas('book', function ($q) {
                    $q->where('judul', 'like', "%{$this->search}%");
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.borrowing.index', [
            'borrowings' => $borrowings
        ])->layout('components.layouts.admin');
    }
}
