<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index() { return view('login'); }

    public function dashboard()
{
    return Inertia::render('Dashboard'); // Ini akan memanggil file resources/js/Pages/Dashboard.jsx
}

    public function checkLogin(Request $request)

    
    {
        // Logika Akun Demo
        if ($request->nisn == 'Demo561' && $request->password == 'Demo123') {
            return redirect()->route('dashboard');
        }

        return redirect()->back()->with('error', 'Email / NISN dan PW anda tidak sesuai dengan sistem');
    }

    public function dompet()
{
    return view('dompet');
}
}