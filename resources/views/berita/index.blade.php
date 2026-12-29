@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Berita List -->
    <h2 class="text-2xl font-semibold text-yellow-400 text-center mb-8">BERITA TERKINI</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($berita as $item)
        <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300 border border-green-100">
            @if($item->gambar)
            <img 
                src="{{ Storage::url($item->gambar) }}" 
                alt="{{ $item->judul }}" 
                class="w-full h-48 object-cover"
            >
            @endif
            <div class="p-5">
                <h3 class="text-xl font-semibold yellow-400-700 mb-2">{{ $item->judul }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($item->konten), 120) }}</p>
                <div class="flex justify-end">
                    <a 
                        href="{{ route('berita.show', $item->id) }}" 
                        class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white text-sm font-medium rounded-full hover:bg-yellow-700 transition-colors duration-300"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Baca Selengkapnya
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $berita->links() }}
    </div>
</div>
@endsection