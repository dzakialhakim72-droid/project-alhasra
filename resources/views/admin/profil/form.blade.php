@extends('admin.layouts.admin')

@section('title', 'Profil Perusahaan')

@php
    $fields = [
        'nama' => 'Nama Usaha',
        'pengelola' => 'Pengelola',
        'alamat' => 'Alamat',
        'jam_operasional' => 'Jam Operasional',
        'layanan' => 'Layanan',
        'keunggulan' => 'Keunggulan',
        'instagram' => 'Instagram (tanpa @)',
    ];
@endphp

@section('content')
<h2 class="fw-bold mb-3">Profil Perusahaan</h2>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="{{ route('admin.profil.update') }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            @foreach ($fields as $name => $label)
                <div class="mb-3">
                    <label for="{{ $name }}" class="form-label fw-bold">{{ $label }}</label>
                    <input type="text" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $profil->$name) }}"
                        class="form-control @error($name) is-invalid @enderror">
                    @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach

            <button type="submit" class="btn btn-danger">Simpan Profil</button>
            <a href="{{ route('profile') }}" target="_blank" class="btn btn-outline-secondary">Lihat Halaman Profile</a>
        </form>
    </div>
</div>
@endsection
