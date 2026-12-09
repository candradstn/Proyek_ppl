@extends('layouts.public')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
    @php
        $tipe = $kamar->tipeKamar;

        if ($kamar->foto) {
            $urlFotoUtama = asset('storage/' . $kamar->foto);
        } else {
            $urlFotoUtama = asset('images/kamar/standart.jpg');
        }
    @endphp

    <p>
        <a href="{{ route('katalog') }}">Katalog Kamar</a>
        / Detail Kamar
    </p>

    <div class="row">
        <div class="col-12 mb-3">
            <div class="row g-2 mb-3">
                <div class="col-lg-7">
                    <img
    src="{{ $urlFotoUtama }}"
    class="img-fluid w-100 rounded"
    alt="Foto utama kamar {{ $kamar->nomor_kamar }}"
    style="height: 420px; object-fit: cover;"
    onerror="this.onerror=null; this.src='{{ asset('images/kamar/standart.jpg') }}';"
>
                </div>

                <div class="col-lg-5">
                    <div class="row g-2">
                        @for ($nomorFoto = 2; $nomorFoto <= 5; $nomorFoto++)
                            @php
                                $kolomFoto = 'foto_' . $nomorFoto;

                                if ($kamar->$kolomFoto) {
                                    $urlFotoTambahan = asset('storage/' . $kamar->$kolomFoto);
                                } else {
                                    $urlFotoTambahan = asset('images/kamar/standart.jpg');
                                }
                            @endphp

                            <div class="col-6">
                                <img
                                    src="{{ $urlFotoTambahan }}"
                                    class="img-fluid w-100 rounded"
                                    alt="Foto {{ $nomorFoto }} kamar {{ $kamar->nomor_kamar }}"
                                    style="height: 206px; object-fit: cover;"
                                    onerror="this.onerror=null; this.src='{{ asset('images/kamar/standart.jpg') }}';"
                                >
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h1 class="h3">
                        {{ $tipe ? $tipe->nama_tipe : 'Detail Kamar' }}
                    </h1>

                    <p class="text-muted">
                        Kamar {{ $kamar->nomor_kamar }}
                        · Lantai {{ $kamar->lantai }}
                    </p>

                    @if ($tipe)
                        <hr>

                        <h2 class="h5">Fasilitas Kamar</h2>
                        <p>{{ $tipe->fasilitas ?: 'Fasilitas belum dicatat.' }}</p>

                        <p>
                            Kapasitas:
                            {{ $tipe->kapasitas_tamu }} tamu
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 mb-3">
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="h5">Ringkasan Harga</h2>

                            @if ($tipe)
                                <p class="fs-4 fw-bold text-primary mb-md-0">
                                    Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }}
                                    <span class="fs-6 text-muted fw-normal">/ malam</span>
                                </p>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('booking.index', ['kamar' => $kamar->id_kamar]) }}"
                               class="btn btn-primary w-100">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
