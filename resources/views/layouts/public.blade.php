<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog Kamar') | Reservasi Hotel</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .hero-katalog {
            color: white;
            background: linear-gradient(120deg, #164e63, #2563eb);
            border-radius: 16px;
        }

        .gambar-kamar {
            min-height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: linear-gradient(135deg, #64748b, #334155);
            font-size: 3rem;
        }

        .harga-kamar {
            color: #0d6efd;
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand bg-white border-bottom sticky-top">
        <div class="container">
            <div class="d-flex align-items-center gap-4">
                <a class="navbar-brand d-flex align-items-center me-0" href="{{ route('katalog') }}">
                    <img src="{{ asset('images/hotel-california.png') }}"
                         alt="Hotel California"
                         style="height: 48px; width: auto;">
                </a>

                <ul class="navbar-nav flex-row gap-2">
                    <li class="nav-item">
                        <a href="{{ route('katalog') }}"
                           class="nav-link px-2 {{ request()->routeIs('katalog') ? 'fw-semibold text-primary' : 'text-secondary' }}">
                            Katalog Kamar
                        </a>
                    </li>
                    @if (auth()->check() && session('user_role') === 'tamu')
                        <li class="nav-item">
                            <a href="{{ route('reservasi.saya') }}"
                               class="nav-link px-2 {{ request()->routeIs('reservasi.saya') ? 'fw-semibold text-primary' : 'text-secondary' }}">
                                Riwayat Reservasi Saya
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @else
                    @if (session('user_role') === 'admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                    @elseif (session('user_role') === 'resepsionis')
                        <a href="{{ route('reservasi.index') }}" class="btn btn-outline-primary btn-sm">Kelola Reservasi</a>
                    @elseif (session('user_role') === 'housekeeper')
                        <a href="{{ route('cleaning.index') }}" class="btn btn-outline-primary btn-sm">Cleaning Kamar</a>
                    @endif

                    <span class="text-muted small d-none d-md-inline">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-4">
        <div class="container text-muted small">
            Reservasi Hotel
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
