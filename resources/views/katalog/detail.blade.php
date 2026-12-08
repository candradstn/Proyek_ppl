@extends('layouts.public')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
    @php
        $tipe = $kamar->tipeKamar;
        $namaFoto = $tipe
            ? strtolower(str_replace(' ', '-', $tipe->nama_tipe))
            : 'default';
        if ($kamar->nomor_kamar == '101') {
            $namaFoto = 'kamar-101';
        } elseif ($kamar->nomor_kamar == '102') {
            $namaFoto = 'kamar-102';
        } elseif ($kamar->nomor_kamar == '201') {
            $namaFoto = 'kamar-201';
        } elseif ($kamar->nomor_kamar == '202') {
            $namaFoto = 'kamar-202';
        } elseif ($kamar->nomor_kamar == '301') {
            $namaFoto = 'kamar-301';
        } elseif ($kamar->nomor_kamar == '401') {
            $namaFoto = 'kamar-401';
        }
        $fotoUtama = $namaFoto . '.jpg';
        $pathFotoUtama = public_path('images/kamar/' . $fotoUtama);
        $fotoUtamaAda = file_exists($pathFotoUtama) && filesize($pathFotoUtama) > 0;
    @endphp

    <p>
        <a href="{{ route('katalog') }}">Katalog Kamar</a>
        / Detail Kamar
    </p>

    <div class="row">
        <div class="col-12 mb-3">
            <div class="row g-2 mb-3">
                <div class="col-lg-7">
                    @if ($fotoUtamaAda)
                        <img
                            src="{{ asset('images/kamar/' . $fotoUtama) }}"
                            class="img-fluid w-100 rounded"
                            alt="Foto utama kamar {{ $kamar->nomor_kamar }}"
                            style="height: 420px; object-fit: cover;"
                        >
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light text-muted border rounded text-center"
                             style="height: 420px;">
                            Foto utama kamar belum tersedia
                        </div>
                    @endif
                </div>

                <div class="col-lg-5">
                    <div class="row g-2">
                        @for ($nomorFoto = 2; $nomorFoto <= 5; $nomorFoto++)
                            @php
                                $namaFotoTambahan = $namaFoto . '-' . $nomorFoto . '.jpg';
                                $pathFotoTambahan = public_path('images/kamar/' . $namaFotoTambahan);
                                $fotoTambahanAda = file_exists($pathFotoTambahan) && filesize($pathFotoTambahan) > 0;
                            @endphp

                            <div class="col-6">
                                @if ($fotoTambahanAda)
                                    <img
                                        src="{{ asset('images/kamar/' . $namaFotoTambahan) }}"
                                        class="img-fluid w-100 rounded"
                                        alt="Foto {{ $nomorFoto }} kamar {{ $kamar->nomor_kamar }}"
                                        style="height: 206px; object-fit: cover;"
                                    >
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light text-muted border rounded text-center"
                                         style="height: 206px;">
                                        Foto {{ $nomorFoto }} belum tersedia
                                    </div>
                                @endif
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
