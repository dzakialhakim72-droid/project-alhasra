@extends('layouts.app')

@section('title', 'Galeri - Mie Ayam dan Bakso Al Hasra')

@section('content')
<div class="mb-4 text-center">
    <h2 class="fw-bold">Galeri</h2>
    <p class="text-muted">Dokumentasi Mie Ayam dan Bakso Al Hasra.</p>
</div>

<div class="row g-4">
    @forelse ($galeris as $galeri)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ asset('images/galeri/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                    class="card-img-top" style="height: 180px; object-fit: cover;">
                <div class="card-body p-3">
                    <div class="fw-bold">{{ $galeri->judul }}</div>
                    @if ($galeri->keterangan)
                        <div class="small text-muted">{{ $galeri->keterangan }}</div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">Belum ada foto galeri.</div>
        </div>
    @endforelse
</div>
@endsection
