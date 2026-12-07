@extends('admin.layouts.admin')

@section('title', 'Kelola Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Kelola Artikel / Berita</h2>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-danger">+ Tambah Artikel</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikels as $artikel)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($artikel->gambar)
                                <img src="{{ asset('images/artikel/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}"
                                    style="width: 64px; height: 48px; object-fit: cover;" class="rounded">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>{{ $artikel->judul }}</td>
                        <td>
                            <span class="badge {{ $artikel->status === 'terbit' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($artikel->status) }}</span>
                        </td>
                        <td>{{ $artikel->created_at?->format('d-m-Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('admin.artikel.destroy', $artikel) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
