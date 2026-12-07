@extends('layouts.app')

@section('title', $artikel->judul . ' - Mie Ayam dan Bakso Al Hasra')

@section('content')
<a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali ke Artikel</a>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0">
            @if ($artikel->gambar)
                <img src="{{ asset('images/artikel/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}"
                    class="card-img-top" style="max-height: 360px; object-fit: cover;">
            @endif
            <div class="card-body p-4">
                <div class="small text-muted mb-2">{{ $artikel->created_at?->format('d M Y') }}</div>
                <h2 class="fw-bold mb-3">{{ $artikel->judul }}</h2>
                <div style="white-space: pre-line;">{{ $artikel->isi }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
