@extends('layouts.app')

@section('title', 'Profile - Mie Ayam dan Bakso Al Hasra')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            @if (file_exists(public_path('images/kedai.jpg')))
                <img src="{{ asset('images/kedai.jpg') }}" alt="{{ $profil['nama'] }}"
                    class="card-img-top" style="max-height: 320px; object-fit: cover;">
            @endif
            <div class="card-body p-4">
                <h2 class="fw-bold mb-3">{{ $profil['nama'] }}</h2>
                <p>
                    {{ $profil['nama'] }} dikelola oleh {{ $profil['pengelola'] }}. Kami menyajikan bakso,
                    mie ayam, dan es teh. Baksonya dibuat sendiri, dan pelanggan bisa menikmatinya langsung di tempat.
                </p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Pengelola</span>
                        <span>{{ $profil['pengelola'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Alamat</span>
                        <span>{{ $profil['alamat'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Jam Operasional</span>
                        <span>{{ $profil['jam_operasional'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Layanan</span>
                        <span>{{ $profil['layanan'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Keunggulan</span>
                        <span>{{ $profil['keunggulan'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="fw-bold text-muted">Instagram</span>
                        <a href="https://www.instagram.com/{{ $profil['instagram'] }}" target="_blank"
                            rel="noopener">{{ '@' . $profil['instagram'] }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection