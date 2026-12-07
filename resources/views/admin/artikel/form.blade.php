@extends('admin.layouts.admin')

@php $edit = $artikel->exists; @endphp

@section('title', $edit ? 'Ubah Artikel' : 'Tambah Artikel')

@section('content')
<a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali</a>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h3 class="fw-bold mb-4">{{ $edit ? 'Ubah Artikel' : 'Tambah Artikel' }}</h3>

        <form action="{{ $edit ? route('admin.artikel.update', $artikel) : route('admin.artikel.store') }}" method="POST"
            enctype="multipart/form-data" novalidate>
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="judul" class="form-label fw-bold">Judul</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $artikel->judul) }}"
                    class="form-control @error('judul') is-invalid @enderror">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="ringkasan" class="form-label fw-bold">Ringkasan</label>
                <textarea name="ringkasan" id="ringkasan" rows="2"
                    class="form-control @error('ringkasan') is-invalid @enderror">{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
                @error('ringkasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label fw-bold">Isi Artikel</label>
                <textarea name="isi" id="isi" rows="8"
                    class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel->isi) }}</textarea>
                @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label fw-bold">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="terbit" @selected(old('status', $artikel->status) === 'terbit')>Terbit</option>
                        <option value="draft" @selected(old('status', $artikel->status) === 'draft')>Draft</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-4">
                    <label for="gambar" class="form-label fw-bold">Gambar {{ $edit ? '(kosongkan jika tidak diganti)' : '(opsional)' }}</label>
                    @if ($edit && $artikel->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('images/artikel/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}"
                                style="height: 80px; object-fit: cover;" class="rounded border">
                        </div>
                    @endif
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                        class="form-control @error('gambar') is-invalid @enderror">
                    <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-danger">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
