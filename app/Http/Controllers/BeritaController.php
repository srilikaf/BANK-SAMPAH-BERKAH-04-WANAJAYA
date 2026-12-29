<?php

namespace App\Http\Controllers;

use App\Models\Berita; // Pastikan menggunakan model Berita
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->paginate(6); // Perbaiki penulisan metode
        return view('berita.index', compact('berita')); // Gunakan tanda kurung biasa
        // $this->authorize('viewAny', Berita::class); // Cek policy
        // return view('berita.index', ['berita' => Berita::all()]);
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.show', compact('berita'));
    }

}