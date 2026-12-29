@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-yellow-400 mb-6">Hubungi Kami</h1>
    
    <div class="grid md:grid-cols-2 gap-8">
        <!-- Form Kontak -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4">Kirim Pesan</h2>
            
            @if(session('success'))
            <div class="bg-emerald-100 text-emerald-800 p-4 mb-4 rounded">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('kontak.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="nama" class="block text-gray-700 mb-2">Nama</label>
                    <input type="text" id="nama" name="nama" 
                           class="w-full px-4 py-2 border rounded focus:ring-emerald-500 focus:border-emerald-500"
                           required>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email"
                           class="w-full px-4 py-2 border rounded focus:ring-emerald-500 focus:border-emerald-500" 
                           required>
                </div>

                <div class="mb-4">
                    <label for="subjek" class="block text-gray-700 mb-2">Subjek</label>
                    <input type="text" id="subjek" name="subjek"
                           class="w-full px-4 py-2 border rounded focus:ring-emerald-500 focus:border-emerald-500"
                           required>
                </div>

                <div class="mb-4">
                    <label for="pesan" class="block text-gray-700 mb-2">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5"
                              class="w-full px-4 py-2 border rounded focus:ring-emerald-500 focus:border-emerald-500"
                              required></textarea>
                </div>

                <button type="submit" 
                        class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600 transition">
                    Kirim Pesan
                </button>
            </form>
        </div>

        <!-- Info Kontak -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4">Kontak Kami</h2>
            
            <div class="space-y-4">
                <div class="flex items-start">
                    <svg class="h-6 w-6 text-yellow-400 mt-1 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <h3 class="font-medium">Alamat</h3>
                        <p class="text-gray-600">Jl. Sembada Raya, Kec. Cibitung, Kab. Bekasi, Jawa Barat 40615</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="h-6 w-6 text-yellow-400 mt-1 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <div>
                        <h3 class="font-medium">Telepon</h3>
                        <p class="text-gray-600">022-5496424</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="h-6 w-6 text-yellow-400 mt-1 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <h3 class="font-medium">Email</h3>
                        <p class="text-gray-600">info.banksampahberkah04@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection