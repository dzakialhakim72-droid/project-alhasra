@extends('admin.layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Kelola Galeri</h2>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-danger">+ Tambah Foto</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($galeris as $galeri)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('images/galeri/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                                style="width: 80px; height: 60px; object-fit: cover;" class="rounded">
                        </td>
                        <td>{{ $galeri->judul }}</td>
                        <td>{{ $galeri->keterangan }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada foto galeri.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
