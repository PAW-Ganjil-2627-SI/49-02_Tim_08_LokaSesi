<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Event & Workshop')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-app sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Event &amp; Workshop</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto">

                    {{-- Beranda (dashboard) hanya untuk yang sudah login --}}
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                               href="{{ route('dashboard') }}">Beranda</a>
                        </li>
                    @endauth

                    {{-- Event: untuk semua orang (tamu, user, admin) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}"
                           href="{{ route('events.index') }}">Event</a>
                    </li>

                    {{-- Menu untuk yang sudah login --}}
                    @auth
                        @if(auth()->user()->role === 'admin')
                            {{-- ADMIN: kelola speaker, tiket, peserta, laporan --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('speakers.*') ? 'active' : '' }}"
                                   href="{{ route('speakers.index') }}">Speaker</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('tiket.index', 'tiket.create', 'tiket.edit') ? 'active' : '' }}"
                                   href="{{ route('tiket.index') }}">Tiket</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('peserta.*') ? 'active' : '' }}"
                                   href="{{ route('peserta.index') }}">Peserta</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                                   href="{{ route('admin.laporan') }}">Laporan</a>
                            </li>
                        @else
                            {{-- USER: speaker & tiket dilihat lewat detail event --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('tiket.saya') ? 'active' : '' }}"
                                   href="{{ route('tiket.saya') }}">Tiket Saya</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('peserta.*') ? 'active' : '' }}"
                                   href="{{ route('peserta.index') }}">Biodata Saya</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                {{-- Sisi kanan: user yang login --}}
                @auth
                    <div class="d-flex align-items-center gap-3">
                        <div class="user-chip">
                            <span class="user-name">{{ \Illuminate\Support\Str::title(auth()->user()->name) }}</span>
                            <span class="user-role">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'User' }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </div>
                @endauth

                {{-- Sisi kanan: tamu --}}
                @guest
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Periksa kembali isian kamu:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="app-footer">
        <div class="container">Sistem Pengelolaan Event &amp; Workshop &middot; Kelompok 8</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>