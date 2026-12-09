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
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Kamar">
                    <h2>{{ $totalKamar }}</h2>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Tamu">
                    <h2>{{ $totalTamu }}</h2>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Metode Pembayaran">
                    <h2>{{ $totalMetodePembayaran }}</h2>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Channel Reservasi">
                    <h2>{{ $totalChannelReservasi }}</h2>
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card judul="Jenis Denda">
                    <h2>{{ $totalJenisDenda }}</h2>
                </x-card>
            </div>
        </div>
        @else
    @endif
@endsection
