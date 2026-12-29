@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="hero-section mb-5">
        <div class="container text-center">
            <h1 class="display-4">JANGAN BIARKAN SAMPAH CUMA MENJADI SAMPAH!</h1>
            <p class="lead">Bareng Bank Sampah Berkah 04, kamu bisa bikin sampah punya nilai</p>
        </div>
    </div>

    <h2 class="text-center mb-4">Daftar Berita Terkini</h2>
    
    @foreach($berita as $item)
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">{{ $item->judul }}</h3>
            <p class="card-text">{{ Str::limit($item->konten, 200) }}</p>
            <a href="{{ route('berita.show', $item->id) }}" class="btn btn-success">
                Baca Selengkapnya
            </a>
        </div>
    </div>
    @endforeach

    <div class="d-flex justify-content-center mt-4">
        {{ $berita->links() }}
    </div>
</div>
@endsection