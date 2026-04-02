<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function siswa()
    {
        return view('pages.siswa.dashboard');
    }

    public function admin()
    {
        return view('pages.admin.dashboard');
    }

    public function superAdmin()
    {
        return view('pages.super_admin.dashboard');
    }
}
