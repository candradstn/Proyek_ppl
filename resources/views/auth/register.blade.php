@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
<div class="register-box">
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header text-center">
            <a href="{{ route('katalog') }}" class="h2 text-decoration-none text-dark">
                 <img src="{{ asset('images/hotel-california.png') }}"
                 alt="Hotel California"
                 style="height: 40px; width: auto;">
            </a>
        </div>

        <div class="card-body register-card-body">
            <p class="register-box-msg">Daftar akun tamu baru</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="input-group mb-3">
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Nama lengkap" value="{{ old('name') }}" required autofocus>
                    <div class="input-group-text">
                        <span class="bi bi-person"></span>
                    </div>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Email" value="{{ old('email') }}" required>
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
                           placeholder="Password (minimal 8 karakter)" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Daftar</button>
                </div>
            </form>

            <p class="mb-0 small">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk di sini</a>
            </p>
        </div>

        <div class="card-footer bg-white text-center py-2">
            <a href="{{ route('katalog') }}" class="text-secondary text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
