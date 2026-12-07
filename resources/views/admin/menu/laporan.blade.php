<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0; text-align: center; }
        .sub { text-align: center; margin: 2px 0 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 5px 6px; text-align: left; vertical-align: middle; }
        th { background: #dc3545; color: #fff; }
        .r { text-align: right; }
        .c { text-align: center; }
        .foot { margin-top: 12px; }
    </style>
</head>
<body>
    <h1>LAPORAN DATA MENU</h1>
    <div class="sub">Mie Ayam dan Bakso Al Hasra &middot; Dicetak: {{ $tanggal }}</div>

    <table>
        <thead>
            <tr>
                <th class="c" style="width: 5%;">No</th>
                <th class="c" style="width: 14%;">Foto</th>
                <th>Nama Menu</th>
                <th style="width: 14%;">Kategori</th>
                <th style="width: 14%;">Porsi</th>
                <th class="r" style="width: 15%;">Harga</th>
                <th class="c" style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">
                        @if ($menu->foto_uri)
                            <img src="{{ $menu->foto_uri }}" alt="{{ $menu->nama }}" style="width: 70px; height: 52px;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $menu->nama }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td>{{ $menu->porsi }}</td>
                    <td class="r">{{ $menu->harga_rupiah }}</td>
                    <td class="c">{{ ucfirst($menu->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="c">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">
        Total menu: <strong>{{ $menus->count() }}</strong> &nbsp;|&nbsp;
        Tersedia: <strong>{{ $menus->where('status', 'tersedia')->count() }}</strong> &nbsp;|&nbsp;
        Harga terendah: <strong>Rp {{ number_format($menus->min('harga') ?? 0, 0, ',', '.') }}</strong>
    </div>
</body>
</html>
