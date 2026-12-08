@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="login-box">
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header text-center">
            <a href="{{ route('katalog') }}" class="h2 text-decoration-none text-dark">
                <b>Reservasi</b> Hotel
            </a>
        </div>

        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk ke akun Anda</p>

            @if (session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group mb-3">
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Email" value="{{ old('email') }}" required autofocus>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row align-items-center mb-3">
                    <div class="col-7">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </div>
                </div>
            </form>

            @if (Route::has('password.request'))
                <p class="mb-1 small">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </p>
            @endif

            @if (Route::has('register'))
                <p class="mb-0 small">
                    Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a>
                </p>
            @endif
        </div>

        <div class="card-footer bg-white text-center py-2">
            <a href="{{ route('katalog') }}" class="text-secondary text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
