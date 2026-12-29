@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8">
    <!-- Header Section -->
    <div class="mb-6 md:mb-8">
        <div class="border-b border-emerald-200 pb-4 md:pb-6">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-yellow-500 leading-tight">
                {{ $berita->judul }}
            </h1>
            <div class="mt-3 flex items-center text-gray-500 text-sm sm:text-base">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ $berita->created_at->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Featured Image -->
    @if($berita->gambar)
    <div class="mb-6 md:mb-8 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
        <img 
            src="{{ Storage::url($berita->gambar) }}" 
            alt="{{ $berita->judul }}"
            class="w-full h-auto object-cover max-h-64 sm:max-h-80 md:max-h-96 lg:max-h-[480px]"
            loading="lazy"
        >
    </div>
    @endif

    <!-- Article Content -->
    <article class="prose prose-sm sm:prose-base md:prose-lg lg:prose-xl prose-headings:text-emerald-800 prose-a:text-emerald-600 hover:prose-a:text-emerald-800 prose-img:rounded-lg prose-img:shadow-md max-w-none mx-auto">
        {!! $berita->konten !!}
    </article>

    <!-- Action Buttons -->
    <div class="mt-8 md:mt-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <a href="{{ route('berita.index') }}" 
           class="order-2 sm:order-1 w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 sm:px-6 sm:py-3 bg-yellow-500 text-white text-sm sm:text-base font-medium rounded-md hover:bg-yellow-700 transition-colors duration-200 shadow-sm">
           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
               <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
           </svg>
           Kembali ke Daftar Berita
        </a>
        
        <div class="order-1 sm:order-2 w-full sm:w-auto flex justify-end space-x-3">
            <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm sm:text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
                Simpan
            </button>
            <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm sm:text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                Bagikan
            </button>
        </div>
    </div>
</div>
@endsection