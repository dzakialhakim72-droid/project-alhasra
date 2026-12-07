@extends('layouts.app')

@section('title', 'Home - Mie Ayam dan Bakso Al Hasra')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Mie Ayam dan Bakso Al Hasra</h1>
    <p class="lead text-muted mb-4">
        Bakso, mie ayam, dan es teh. {{ $total }} pilihan menu, harga mulai Rp {{ number_format($termurah, 0, ',', '.') }}.
    </p>
    <a class="btn btn-danger btn-lg" href="{{ route('menu.index') }}">Lihat Menu</a>
</div>
@endsection