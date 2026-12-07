@extends('admin.layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="fw-bold mb-0">Kelola Menu / Produk</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.menu.laporan') }}" target="_blank" class="btn btn-outline-danger">Cetak PDF</a>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-danger">+ Tambah Menu</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('images/menu/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                                style="width: 64px; height: 48px; object-fit: cover;" class="rounded">
                        </td>
                        <td>{{ $menu->nama }}</td>
                        <td>{{ $menu->kategori }}</td>
                        <td>{{ $menu->harga_rupiah }}</td>
                        <td>
                            <span class="badge {{ $menu->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($menu->status) }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.menu.edit', $menu) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus menu {{ addslashes($menu->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
