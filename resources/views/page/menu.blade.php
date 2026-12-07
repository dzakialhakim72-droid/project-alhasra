@extends('layouts.app')

@section('title', 'Menu - Mie Ayam dan Bakso Al Hasra')

@section('content')
<div class="mb-4 text-center">
    <h2 class="fw-bold">Daftar Menu</h2>
    <p class="text-muted">Semua menu Mie Ayam dan Bakso Al Hasra.</p>
</div>

@forelse ($menus as $kategori => $items)
    <h4 class="fw-bold border-bottom pb-2 mb-3 mt-4">{{ $kategori }}</h4>
    <div class="row g-4">
        @foreach ($items as $menu)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('images/menu/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                        class="card-img-top" style="height: 180px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge {{ $menu->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }} mb-2">
                            {{ ucfirst($menu->status) }}
                        </span>
                        <h5 class="card-title">{{ $menu->nama }}</h5>
                        <p class="card-text text-muted small">{{ $menu->deskripsi }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-danger fs-5">{{ $menu->harga_rupiah }}</span>
                        <a href="{{ route('menu.show', $menu->id) }}" class="btn btn-sm btn-outline-danger">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@empty
    <div class="alert alert-warning text-center">
        Belum ada data menu. Jalankan <code>php artisan migrate:fresh --seed</code>.
    </div>
@endforelse
@endsection
