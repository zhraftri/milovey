<?php

namespace App\Livewire\Admin\Student;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteStudent(User $user)
    {
        if ($user->role !== 'siswa') {
            session()->flash('error', 'Hanya data siswa yang dapat dihapus.');
            return;
        }

        $user->delete();
        session()->flash('success', 'Data siswa berhasil dihapus.');
    }

    public function render()
    {
        $students = User::query()
            ->where('role', 'siswa')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('nisn', 'like', "%{$this->search}%")
                    ->orWhere('jurusan', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.student.index', [
            'students' => $students
        ])->layout('components.layouts.admin');
    }
}
