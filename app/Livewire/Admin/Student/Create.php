<?php

namespace App\Livewire\Admin\Student;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $email;
    public $username;
    public $nisn;
    public $jurusan;
    public $alamat;
    public $password;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'username' => 'required|string|unique:users,username|max:255',
        'nisn' => ['required', 'string', 'unique:users,nisn', 'regex:/^[PL][0-9]{9}$/'],
        'jurusan' => 'required|string|max:255',
        'alamat' => 'nullable|string',
        'password' => 'required|string|min:6',
    ];

    protected $messages = [
        'nisn.regex' => 'Format Nomor Identitas harus diawali L/P diikuti 9 digit angka (Contoh: P123456789).',
    ];

    public function store()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'username' => $this->username,
            'nisn' => $this->nisn,
            'jurusan' => $this->jurusan,
            'alamat' => $this->alamat,
            'password' => Hash::make($this->password),
            'role' => 'siswa',
        ]);

        session()->flash('success', "Siswa '{$this->name}' berhasil ditambahkan ke database.");

        return redirect()->route('admin.students');
    }

    public function render()
    {
        return view('livewire.admin.student.create')
            ->layout('components.layouts.admin');
    }
}
