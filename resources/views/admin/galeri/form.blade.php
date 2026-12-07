@extends('admin.layouts.admin')

@php $edit = $galeri->exists; @endphp

@section('title', $edit ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali</a>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h3 class="fw-bold mb-4">{{ $edit ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri' }}</h3>

        <form action="{{ $edit ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}" method="POST"
            enctype="multipart/form-data" novalidate>
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="judul" class="form-label fw-bold">Judul</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $galeri->judul) }}"
                    class="form-control @error('judul') is-invalid @enderror">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="3"
                    class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $galeri->keterangan) }}</textarea>
                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="gambar" class="form-label fw-bold">Foto {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
                @if ($edit && $galeri->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('images/galeri/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                            style="height: 100px; object-fit: cover;" class="rounded border">
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar" accept="image/*"
                    class="form-control @error('gambar') is-invalid @enderror">
                <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
