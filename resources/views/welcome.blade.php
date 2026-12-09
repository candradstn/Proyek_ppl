@extends('layouts.public')

@section('title', 'Katalog Kamar')

@section('content')
    <div class="card bg-primary text-white mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-bold">Temukan Kamar untuk Masa Inap Anda</h1>
                    <p class="mb-3">
                        Lihat tipe kamar, fasilitas, kapasitas, dan harga sebelum memesan.
                    </p>
                    <div class="card card-outline card-primary mb-0">
    <div class="card-body">
        <h2 class="h5 mb-3">Cari Kamar</h2>

        <form action="{{ route('katalog') }}" method="GET">
    <div class="row align-items-end">
        <div class="col-md-5 mb-3">
            <label for="id_tipe">Tipe Kamar</label>
            <select name="id_tipe" id="id_tipe" class="form-control">
                <option value="">-- Semua Tipe Kamar --</option>

                @foreach ($tipeKamars as $tipe)
                    <option value="{{ $tipe->id_tipe }}"
                        {{ request('id_tipe') == $tipe->id_tipe ? 'selected' : '' }}>
                        {{ $tipe->nama_tipe }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-5 mb-3">
            <label for="kapasitas_tamu">Jumlah Tamu</label>
            <input
                type="number"
                name="kapasitas_tamu"
                id="kapasitas_tamu"
                class="form-control"
                min="1"
                value="{{ request('kapasitas_tamu') }}"
                placeholder="Contoh: 2">
        </div>

        <div class="col-md-2 mb-3">
            <button type="submit" class="btn btn-primary btn-block">
                Cek
            </button>
        </div>
    </div>
</form>
                    </div>
                </div>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-light text-dark fs-6">
                        {{ $kamarKosong->count() }} kamar tersedia
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div id="daftar-kamar" class="mb-3">
        <h2>Kamar yang Tersedia</h2>
        <p class="text-muted">
            Pilih kamar, lalu lanjutkan pemesanan melalui akun tamu.
        </p>
    </div>

    <div class="row">
        @forelse ($kamarKosong as $kamar)
            @php
                $tipe = $kamar->tipeKamar;

                if ($kamar->foto) {
                    $urlFoto = asset('storage/' . $kamar->foto);
                } else {
                    $urlFoto = asset('images/kamar/standart.jpg');
                }
            @endphp

            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100">
                    <a href="{{ route('kamar.detail', $kamar->id_kamar) }}" class="text-decoration-none">
                        <img
    src="{{ $urlFoto }}"
    class="card-img-top"
    alt="Foto kamar {{ $kamar->nomor_kamar }}"
    style="height: 210px; object-fit: cover;"
    onerror="this.onerror=null; this.src='{{ asset('images/kamar/standart.jpg') }}';"
>
                    </a>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h3 class="h5">Kamar {{ $kamar->nomor_kamar }}</h3>
                            <span class="badge bg-success">Tersedia</span>
                        </div>

                        <p class="text-muted">
                            {{ $tipe ? $tipe->nama_tipe : 'Tipe belum diatur' }}
                            · Lantai {{ $kamar->lantai }}
                        </p>

                        @if ($tipe)
                            <p>Kapasitas: {{ $tipe->kapasitas_tamu }} tamu</p>
                            <p>Fasilitas: {{ $tipe->fasilitas ?: 'Belum dicatat' }}</p>
                            <p class="text-primary fs-5 fw-bold">
                                Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }}
                                <span class="fs-6 text-muted fw-normal">/ malam</span>
                            </p>
                        @endif

                        <a href="{{ route('kamar.detail', $kamar->id_kamar) }}"
                           class="btn btn-outline-primary w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada kamar yang berstatus tersedia.
                </div>
            </div>
        @endforelse
    </div>
@endsection

