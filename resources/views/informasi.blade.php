@extends('layouts.app')

@section('title', 'Informasi Terkini — Nexora')

@section('content')
<<section class="py-5" style="background: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 50%, #1a1a1a 100%); color: #ffffff; min-height: 100vh; position: relative; overflow: hidden;">
    <div class="container">
        <header class="mb-4 text-center">
            <h1 class="h3 fw-semibold text-primary mb-1">BERITA</h1>
            <p class="h5 fw-normal mb-0" style="color: #ffffff; letter-spacing: -0.5px;">Dapatkan update terbaru seputar SMK Negeri 4 Bogor dan informasi penting lainnya.</p>
        </header>

        @if(isset($news) && $news->count())
            <div class="row g-4">
                @foreach($news as $item)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="card h-100 shadow-sm border-0 hover-shadow">
                            @if($item->gambar)
                                <img src="{{ asset('berita/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
                            @else
                                <img src="https://via.placeholder.com/600x350?text=Informasi" class="card-img-top" alt="{{ $item->judul }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="small text-muted mb-2">{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('d F Y') }}</span>
                                <h2 class="h6 fw-semibold mb-2 text-truncate" title="{{ $item->judul }}">{{ $item->judul }}</h2>
                                <p class="text-muted mb-3 flex-grow-1" style="font-size: 0.9rem; white-space: normal; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
                                    {{ Str::limit(strip_tags($item->isi_berita), 180) }}
                                </p>
                                <a href="#" class="btn btn-sm btn-primary align-self-start">Baca Selengkapnya</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $news->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted mb-1">Belum ada informasi yang tersedia.</p>
            </div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
    .hover-shadow {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-shadow:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.75rem 1.5rem rgba(15, 23, 42, 0.12);
    }
</style>
@endpush
