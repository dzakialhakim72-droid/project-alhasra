<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Mie Ayam dan Bakso Al Hasra</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profile') }}" class="nav-link {{ request()->is('profile') ? 'active fw-bold' : '' }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('menu.index') }}" class="nav-link {{ request()->is('menu*') ? 'active fw-bold' : '' }}">Menu</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('artikel.index') }}" class="nav-link {{ request()->is('artikel*') ? 'active fw-bold' : '' }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('galeri.index') }}" class="nav-link {{ request()->is('galeri') ? 'active fw-bold' : '' }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link {{ request()->is('about') ? 'active fw-bold' : '' }}">About</a>
                </li>
                <li class="nav-item">
                    <a href="{{ session()->has('admin_id') ? route('admin.dashboard') : route('login') }}" class="nav-link {{ request()->is('login') ? 'active fw-bold' : '' }}">{{ session()->has('admin_id') ? 'Dashboard' : 'Login' }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
