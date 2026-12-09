@php
    $tipe = $kamar->tipeKamar;
    $namaFoto = 'kamar-' . $kamar->nomor_kamar;
    if (!file_exists(public_path('images/kamar/' . $namaFoto . '.jpg')) && $tipe) {
        if ($tipe->nama_tipe == 'Standard') {
            $namaFoto = 'kamar-101';
        } elseif ($tipe->nama_tipe == 'Superior') {
            $namaFoto = 'kamar-201';
        } elseif ($tipe->nama_tipe == 'Deluxe') {
            $namaFoto = 'kamar-301';
        } elseif ($tipe->nama_tipe == 'Executive Suite') {
            $namaFoto = 'kamar-401';
        }
    }
    $fotoUtama = $namaFoto . '.jpg';
    $fotoUtamaAda = file_exists(public_path('images/kamar/' . $fotoUtama));
@endphp

<p>
    @if (auth()->check() && session('user_role') == 'resepsionis')
        <a href="{{ route('dashboard') }}">Dashboard</a>
    @else
        <a href="{{ route('katalog') }}">Katalog Kamar</a>
    @endif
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
                            $fotoTambahanAda = file_exists(public_path('images/kamar/' . $namaFotoTambahan));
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
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <h1 class="h3 mb-0">
                        {{ $tipe ? $tipe->nama_tipe : 'Detail Kamar' }}
                    </h1>
                    @if ($kamar->status_kamar == 'Tersedia')
                        <span class="badge bg-success">Tersedia</span>
                    @elseif ($kamar->status_kamar == 'Dipesan')
                        <span class="badge bg-primary">Dipesan</span>
                    @elseif ($kamar->status_kamar == 'Terisi')
                        <span class="badge bg-warning text-dark">Terisi</span>
                    @elseif ($kamar->status_kamar == 'Kotor')
                        <span class="badge bg-danger">Kotor</span>
                    @else
                        <span class="badge bg-info text-dark">{{ $kamar->status_kamar }}</span>
                    @endif
                </div>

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
                                {{ numberToRupiah($tipe->harga_per_malam) }}
                                <span class="fs-6 text-muted fw-normal">/ malam</span>
                            </p>
                        @endif
                    </div>

                    <div class="col-md-4">
                        @if ($kamar->status_kamar == 'Tersedia')
                            @if (session('user_role') == 'resepsionis')
                                <a href="{{ route('reservasi.index') }}"
                                   class="btn btn-primary w-100">
                                    Reservasi Di Tempat
                                </a>
                            @else
                                <a href="{{ route('booking.index', ['kamar' => $kamar->id_kamar]) }}"
                                   class="btn btn-primary w-100">
                                    Pesan Sekarang
                                </a>
                            @endif
                        @else
                            <button type="button" class="btn btn-secondary w-100" disabled>
                                Kamar {{ $kamar->status_kamar }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
