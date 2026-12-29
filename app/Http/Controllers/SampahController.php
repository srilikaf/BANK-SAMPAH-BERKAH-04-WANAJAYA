<?php

namespace App\Http\Controllers;

use App\Models\Sampah;
use Illuminate\Http\Request;

class SampahController extends Controller
{
    // Menampilkan daftar sampah pada halaman dashboard admin
    public function index(Request $request)
    {
        // Ambil parameter filter dari request
        $jenis_sampah = $request->get('jenis_sampah');

        // Filter data berdasarkan jenis sampah
        if ($jenis_sampah) {
            $sampah = Sampah::where('jenis_sampah', $jenis_sampah)->get();
        } else {
            $sampah = Sampah::all(); // Jika tidak ada filter, ambil semua data
        }


        // Return view dengan data sampah dan jenis_sampah
        return view('sampah.index', compact('sampah', 'jenis_sampah'));
    }

    // Menampilkan daftar sampah pada halaman informasi datasampah
    public function indexsampah()
    {
    // Ambil data setiap jenis sampah
        $sampahPlastik = Sampah::where('jenis_sampah', 'Plastik')->get();
        $sampahKaca = Sampah::where('jenis_sampah', 'Kaca')->get();
        $sampahKertas = Sampah::where('jenis_sampah', 'Kertas')->get();
        $sampahLogam = Sampah::where('jenis_sampah', 'Logam')->get();
        $sampahLainnya = Sampah::where('jenis_sampah', 'Lainnya')->get();

        return view('datasampah', compact('sampahPlastik', 'sampahKaca', 'sampahKertas' ,'sampahLogam', 'sampahLainnya'));

    }

    // Menampilkan form untuk menambah data sampah baru
    public function create()
    {
        return view('sampah.create');
    }

    // Menyimpan sampah baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'jenis_sampah' => 'required|in:Plastik,Kaca,Kertas,Logam,Lainnya',
            'nama_sampah' => 'required|string|max:100',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        // Tentukan prefix berdasarkan jenis sampah
        $prefix = '';
        if ($request->jenis_sampah === 'Plastik') {
            $prefix = 'SP'; // Sampah Plastik
        } elseif ($request->jenis_sampah === 'Kaca') {
            $prefix = 'SK'; // Sampah Kaca
        } elseif ($request->jenis_sampah === 'Kertas') {
            $prefix = 'ST'; // Sampah Kertas
        }elseif ($request->jenis_sampah === 'Logam') {
                $prefix = 'SL'; // Sampah Logam
        } elseif ($request->jenis_sampah === 'Lainnya') {
            $prefix = 'SN'; // Sampah Lainnya
        }

        // Cari ID terakhir berdasarkan prefix
        $lastSampah = Sampah::where('id_sampah', 'like', $prefix . '%')->orderBy('id_sampah', 'desc')->first();
        $lastNumber = $lastSampah ? (int) substr($lastSampah->id_sampah, strlen($prefix)) : 0;

        // Generate ID baru
        $newId = $prefix . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

        // Simpan data ke database
        Sampah::create([
            'id_sampah' => $newId,
            'jenis_sampah' => $request->jenis_sampah,
            'nama_sampah' => $request->nama_sampah,
            'harga_per_kg' => $request->harga_per_kg,
        ]);

        return redirect()->route('sampah.index')->with('success', 'Data sampah berhasil ditambahkan dengan ID ' . $newId);
    }

    // Menampilkan detail data sampah
    public function show($id_sampah)
    {
        $sampah = Sampah::findOrFail($id_sampah);
        return view('sampah.show', compact('sampah'));
    }

    // Menampilkan form edit untuk sampah tertentu
    public function edit($id_sampah)
    {
        $sampah = Sampah::findOrFail($id_sampah);
        return view('sampah.edit', compact('sampah'));
    }

    // Memperbarui data sampah di database
    public function update(Request $request, $id_sampah)
    {
        $request->validate([
            'jenis_sampah' => 'required|in:Plastik,Kaca,Kertas,Lainnya',
            'nama_sampah' => 'required|string|max:100',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        $sampah = Sampah::findOrFail($id_sampah);
        $sampah->update($request->all());

        return redirect()->route('sampah.index')->with('success', 'Data sampah berhasil diperbarui!');
    }

    // Menghapus data sampah dari database
    public function destroy($id_sampah)
    {
        $sampah = Sampah::findOrFail($id_sampah);
        $sampah->delete();

        return redirect()->route('sampah.index')->with('success', 'Data sampah berhasil dihapus!');
    }
}
