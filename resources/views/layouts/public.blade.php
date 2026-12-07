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
    <nav class="navbar navbar-expand bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('katalog') }}">
                <img src="{{ asset('images/hotel-california.png') }}"
                     alt="Hotel California"
                     style="height: 48px; width: auto;">
            </a>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @else
                    <span>{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3">
        <div class="container text-muted small">
            Reservasi Hotel
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
