<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak; // Model baru
use Illuminate\Http\Request;

class KontakController extends Controller
{
    // Menampilkan halaman
    public function index()
    {
        return view('kontak');
    }

    // Menyimpan data form
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email',
            'subjek' => 'required|max:255',
            'pesan' => 'required'
        ]);

        PesanKontak::create($validatedData); // Simpan ke database

        return back()->with('success', 'Pesan Anda telah terkirim!');
    }
}