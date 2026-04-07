<?php

namespace App\Livewire\Admin\Borrowing;

use App\Models\Book;
use App\Models\User;
use App\Services\BorrowingService;
use Livewire\Component;

class Create extends Component
{
    public $user_id;
    public $book_id;
    public $duration = 7;

    public $studentSearch = '';
    public $bookSearch = '';

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'book_id' => 'required|exists:books,id',
        'duration' => 'required|integer|min:1|max:30',
    ];

    public function store(BorrowingService $service)
    {
        $this->validate();

        try {
            $user = User::findOrFail($this->user_id);
            $book = Book::findOrFail($this->book_id);

            $service->borrow($user, $book, $this->duration);

            session()->flash('success', "Peminjaman berhasil dicatat untuk '{$user->name}'.");
            return redirect()->route('admin.borrowings');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function selectStudent($id)
    {
        $this->user_id = $id;
        $this->studentSearch = User::find($id)->name;
    }

    public function selectBook($id)
    {
        $this->book_id = $id;
        $this->bookSearch = Book::find($id)->judul;
    }

    public function render()
    {
        $students = User::where('role', 'siswa')
            ->when($this->studentSearch, function($q) {
                $q->where('name', 'like', "%{$this->studentSearch}%");
            })
            ->take(5)
            ->get();

        $books = Book::where('stok', '>', 0)
            ->when($this->bookSearch, function($q) {
                $q->where('judul', 'like', "%{$this->bookSearch}%");
            })
            ->take(5)
            ->get();

        return view('livewire.admin.borrowing.create', [
            'students' => $students,
            'books' => $books
        ])->layout('components.layouts.admin');
    }
}
