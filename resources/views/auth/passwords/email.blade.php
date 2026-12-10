@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
<div class="login-box">
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header text-center">
            <a href="{{ route('katalog') }}" class="h2 text-decoration-none text-dark">
                <img src="{{ asset('images/hotel-california.png') }}"
                 alt="Hotel California"
                 style="height: 40px; width: auto;">
            </a>
        </div>

        <div class="card-body login-card-body">
            <p class="login-box-msg">Masukkan email untuk menerima link reset password</p>

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="input-group mb-3">
                    <input id="email" type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        Kirim
                    </button>
                </div>
            </form>

            <p class="mb-0 small">
                <a href="{{ route('login') }}">Kembali ke halaman Masuk</a>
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
