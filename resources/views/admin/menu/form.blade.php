@extends('admin.layouts.admin')

@php $edit = $menu->exists; @endphp

@section('title', $edit ? 'Ubah Menu' : 'Tambah Menu')

@section('content')
<a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali</a>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h3 class="fw-bold mb-4">{{ $edit ? 'Ubah Menu' : 'Tambah Menu' }}</h3>

        <form action="{{ $edit ? route('admin.menu.update', $menu) : route('admin.menu.store') }}" method="POST"
            enctype="multipart/form-data" novalidate>
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="nama" class="form-label fw-bold">Nama Menu</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $menu->nama) }}"
                    class="form-control @error('nama') is-invalid @enderror">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label fw-bold">Kategori</label>
                    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $menu->kategori) === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" min="0" value="{{ old('harga', $menu->harga) }}"
                        class="form-control @error('harga') is-invalid @enderror">
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="porsi" class="form-label fw-bold">Porsi</label>
                    <input type="text" name="porsi" id="porsi" value="{{ old('porsi', $menu->porsi) }}"
                        placeholder="contoh: 1 mangkok" class="form-control @error('porsi') is-invalid @enderror">
                    @error('porsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label fw-bold">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="tersedia" @selected(old('status', $menu->status) === 'tersedia')>Tersedia</option>
                        <option value="habis" @selected(old('status', $menu->status) === 'habis')>Habis</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="gambar" class="form-label fw-bold">Gambar {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
                @if ($edit && $menu->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('images/menu/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                            style="height: 100px; object-fit: cover;" class="rounded border">
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar" accept="image/*"
                    class="form-control @error('gambar') is-invalid @enderror">
                <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
