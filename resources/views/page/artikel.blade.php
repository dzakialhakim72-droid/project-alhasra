@extends('layouts.app')

@section('title', 'Artikel - Mie Ayam dan Bakso Al Hasra')

@section('content')
<div class="mb-4 text-center">
    <h2 class="fw-bold">Artikel & Berita</h2>
    <p class="text-muted">Kabar terbaru dari Mie Ayam dan Bakso Al Hasra.</p>
</div>

<div class="row g-4">
    @forelse ($artikels as $artikel)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                @if ($artikel->gambar)
                    <img src="{{ asset('images/artikel/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}"
                        class="card-img-top" style="height: 180px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <div class="small text-muted mb-1">{{ $artikel->created_at?->format('d M Y') }}</div>
                    <h5 class="card-title">{{ $artikel->judul }}</h5>
                    <p class="card-text text-muted small">{{ $artikel->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 120) }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('artikel.show', $artikel->slug) }}" class="btn btn-sm btn-outline-danger">Baca selengkapnya</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">Belum ada artikel.</div>
        </div>
    @endforelse
</div>
@endsection
