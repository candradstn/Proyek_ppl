@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="mb-0"><b>Reservasi</b> Hotel</h1>
        </div>

        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk ke akun Anda</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label class="visually-hidden" for="email">Email</label>
                <div class="input-group mb-3">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        placeholder="Email"
                        required
                        autofocus
                    >
                    <div class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <label class="visually-hidden" for="password">Password</label>
                <div class="input-group mb-3">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Password"
                        required
                    >
                    <div class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </div>
                </div>

                <div class="row">
                    <div class="col-8">
                        <div class="form-check">
                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                class="form-check-input"
                                value="1"
                            >
                            <label for="remember" class="form-check-label">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Masuk
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            @if (Route::has('password.request'))
                <p class="mt-3 mb-0">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </p>
            @endif
        </div>
    </div>
@endsection
