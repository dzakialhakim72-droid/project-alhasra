@extends('layouts.app')

@section('title', $menu->nama . ' - Mie Ayam dan Bakso Al Hasra')

@section('content')
<a href="{{ route('menu.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali ke Menu</a>

<div class="card shadow-sm border-0">
    <div class="row g-0">
        <div class="col-md-6">
            <img src="{{ asset('images/menu/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                class="img-fluid rounded-start w-100" style="max-height: 420px; object-fit: cover;">
        </div>
        <div class="col-md-6">
            <div class="card-body p-4">
                <span class="badge bg-danger mb-2">{{ $menu->kategori }}</span>
                <span class="badge {{ $menu->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }} mb-2">
                    {{ ucfirst($menu->status) }}
                </span>
                <h2 class="fw-bold">{{ $menu->nama }}</h2>
                <p class="fs-3 fw-bold text-danger">{{ $menu->harga_rupiah }}</p>
                <p>{{ $menu->deskripsi }}</p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Porsi</span>
                        <span>{{ $menu->porsi }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Kategori</span>
                        <span>{{ $menu->kategori }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@if ($lainnya->isNotEmpty())
    <h5 class="fw-bold mt-5 mb-3">Menu {{ $menu->kategori }} lainnya</h5>
    <div class="row g-3">
        @foreach ($lainnya as $item)
            <div class="col-6 col-md-3">
                <a href="{{ route('menu.show', $item->id) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset('images/menu/' . $item->gambar) }}" alt="{{ $item->nama }}"
                            class="card-img-top" style="height: 110px; object-fit: cover;">
                        <div class="card-body p-2">
                            <div class="small fw-bold">{{ $item->nama }}</div>
                            <div class="small text-danger">{{ $item->harga_rupiah }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection
