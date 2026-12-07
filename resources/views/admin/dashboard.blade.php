@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2 class="fw-bold mb-1">Dashboard</h2>
<p class="text-muted mb-4">Ringkasan data website Mie Ayam dan Bakso Al Hasra.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Menu</div>
                <div class="display-6 fw-bold text-danger">{{ $totalMenu }}</div>
                <div class="small text-muted">{{ $menuTersedia }} tersedia</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Artikel</div>
                <div class="display-6 fw-bold text-danger">{{ $totalArtikel }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Foto Galeri</div>
                <div class="display-6 fw-bold text-danger">{{ $totalGaleri }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Profil Perusahaan</div>
                <div class="fs-5 fw-bold text-danger">{{ $profil ? 'Sudah diisi' : 'Belum diisi' }}</div>
                <a href="{{ route('admin.profil.edit') }}" class="small">Kelola profil</a>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3">Menu Pengelolaan</h5>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.profil.edit') }}" class="btn btn-outline-dark w-100 py-3">Profil Perusahaan</a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-dark w-100 py-3">Produk / Menu</a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-dark w-100 py-3">Artikel / Berita</a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-dark w-100 py-3">Galeri</a>
    </div>
    <div class="col-12">
        <a href="{{ route('admin.menu.laporan') }}" target="_blank" class="btn btn-danger w-100 py-3">Cetak Laporan Menu (PDF)</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Menu Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($menuTerbaru as $m)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $m->nama }}</span>
                        <span class="text-danger">{{ $m->harga_rupiah }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Artikel Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($artikelTerbaru as $a)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $a->judul }}</span>
                        <span class="badge {{ $a->status === 'terbit' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($a->status) }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada artikel.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
