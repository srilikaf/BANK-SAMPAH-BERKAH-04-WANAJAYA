<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PesanKontak;

class PesanKontakController extends Controller
{
   public function index()
    {
        $pesan = PesanKontak::orderBy('created_at', 'desc')->get();
        return view('admin.pesan', compact('pesan'));
    }
}
