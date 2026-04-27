<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Data sederhana untuk dikirim ke view
        $data = [
            'title' => 'Selamat Datang di Project Laravel Saya',
            'features' => ['Cepat', 'Modern', 'Responsive']
        ];
        
        return view('landing', $data);
    }
}