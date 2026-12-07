@extends('layouts.app')

@section('title', 'Dashboard Resepsionis')

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <h4 class="mb-1">Selamat datang, {{ auth()->user()->name ?? 'Resepsionis' }}</h4>
            <p class="text-body-secondary mb-0">
                Pantau kegiatan Front Office dan buka menu operasional dari sini.
            </p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $reservasiAktif }}</h3>
                    <p>Reservasi Aktif</p>
                </div>
                <i class="small-box-icon bi bi-calendar-check"></i>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $checkOutHariIni }}</h3>
                    <p>Check-Out Hari Ini</p>
                </div>
                <i class="small-box-icon bi bi-box-arrow-right"></i>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $folioAktif }}</h3>
                    <p>Folio Aktif</p>
                </div>
                <i class="small-box-icon bi bi-receipt"></i>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>{{ $kamarPerluDibersihkan }}</h3>
                    <p>Kamar Perlu Dibersihkan</p>
                </div>
                <i class="small-box-icon bi bi-stars"></i>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Folio dan Denda</h3>
                </div>
                <div class="card-body">
                    <p class="text-body-secondary">
                        Lihat folio tamu dan catatan pelanggaran untuk proses pelayanan.
                    </p>
                    <a href="{{ route('folio.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-receipt me-1"></i> Buka Folio
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Cleaning Kamar</h3>
                </div>
                <div class="card-body">
                    <p class="text-body-secondary">
                        Lihat daftar kamar yang perlu dibersihkan dan status pengerjaannya.
                    </p>
                    <a href="{{ route('cleaning.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-stars me-1"></i> Buka Cleaning
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
