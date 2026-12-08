@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="mb-0"><b>Hotel</b> California</h1>
        </div>

        <div class="card-body">
            <p class="login-box-msg">Buat akun tamu</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="input-group mb-3">
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control"
                        placeholder="Nama lengkap"
                        autocomplete="name"
                        required
                        autofocus
                    >
                    <div class="input-group-text">
                        <i class="bi bi-person"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        placeholder="Email"
                        autocomplete="email"
                        required
                    >
                    <div class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Password (minimal 8 karakter)"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <div class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input
                        id="password-confirm"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <div class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Daftar
                    </button>
                </div>
            </form>

            <p class="mt-3 mb-0 text-center">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk</a>
            </p>
        </div>
    </div>
@endsection