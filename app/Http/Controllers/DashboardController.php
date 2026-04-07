<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function siswa()
    {
        return view('pages.siswa.dashboard');
    }

    public function admin()
    {
        $stats = [
            'totalBooks' => Book::count(),
            'totalSiswa' => User::where('role', 'siswa')->count(),
            'totalStok' => Book::sum('stok'),
            'peminjamanAktif' => Borrowing::where('status', 'borrowed')->count(),
        ];

        return view('pages.admin.dashboard', compact('stats'));
    }

    public function superAdmin()
    {
        return view('pages.super_admin.dashboard');
    }
}
