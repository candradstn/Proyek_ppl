@extends('layouts.app')

@section('title', 'Dashboard Admin' )

@section('content')
    @if (session('user_role') === 'admin')
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="mb-1">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h4>
                <p class="text-body-secondary mb-0">
                    Kelola seluruh Data Master Hotel dari dashboard ini atau melalui menu di sidebar.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <x-card judul="Tipe Kamar">
                    <h2>{{ $totalTipeKamar }}</h2>
                    <a href="{{ route('tipe-kamar.index') }}" class="text-decoration-none">Kelola Data</a>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Kamar">
                    <h2>{{ $totalKamar }}</h2>
                    <a href="{{ route('kamar.index') }}" class="text-decoration-none">Kelola Data</a>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Tamu">
                    <h2>{{ $totalTamu }}</h2>
                    <a href="{{ route('tamu.index') }}" class="text-decoration-none">Kelola Data</a>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Metode Pembayaran">
                    <h2>{{ $totalMetodePembayaran }}</h2>
                    <a href="{{ route('metode-pembayaran.index') }}" class="text-decoration-none">Kelola Data</a>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Channel Reservasi">
                    <h2>{{ $totalChannelReservasi }}</h2>
                    <a href="{{ route('channel-reservasi.index') }}" class="text-decoration-none">Kelola Data</a>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Jenis Denda">
                    <h2>{{ $totalJenisDenda }}</h2>
                    <a href="{{ route('jenis-denda.index') }}" class="text-decoration-none">Kelola Data</a>
                </x-card>
            </div>
        </div>
        @else
    @endif
@endsection
