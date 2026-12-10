@extends('layouts.public')

@section('title', 'Kartu Booking ' . $reservasi->kode_booking)

@section('content')
@php
    $persenDp = $reservasi->total_harga_kamar > 0
        ? (int) round(($reservasi->nominal_bayar_awal / $reservasi->total_harga_kamar) * 100)
        : (int) ($reservasi->channel->persen_bayar_awal ?? 30);

    if ($reservasi->status_reservasi === 'Confirmed') {
        $judulHalaman = 'Reservasi Terkonfirmasi!';
        $deskripsi = 'Pembayaran DP ' . $persenDp . '% telah diterima dan reservasi Anda langsung terkonfirmasi. Tunjukkan kode booking ini saat Check-In.';
        $borderCard = 'border-success';
        $warnaIkon = 'text-success';
        $ikon = 'bi-check-circle-fill';
        $badgeClass = 'bg-success';
        $labelStatus = 'Confirmed (Terkonfirmasi)';
    } elseif ($reservasi->status_reservasi === 'Checked-In') {
        $judulHalaman = 'Sedang Menginap (Checked-In)';
        $deskripsi = 'Anda sudah tercatat Check-In. Selamat menikmati masa inap Anda di Hotel California.';
        $borderCard = 'border-info';
        $warnaIkon = 'text-info';
        $ikon = 'bi-door-open-fill';
        $badgeClass = 'bg-info text-dark';
        $labelStatus = 'Checked-In';
    } elseif ($reservasi->status_reservasi === 'Selesai') {
        $judulHalaman = 'Reservasi Selesai';
        $deskripsi = 'Terima kasih telah menginap di Hotel California. Reservasi ini telah selesai dan lunas.';
        $borderCard = 'border-secondary';
        $warnaIkon = 'text-success';
        $ikon = 'bi-check-circle-fill';
        $badgeClass = 'bg-secondary';
        $labelStatus = 'Selesai';
    } elseif ($reservasi->status_reservasi === 'Batal') {
        $judulHalaman = 'Reservasi Dibatalkan';
        $deskripsi = 'Reservasi ini telah dibatalkan.';
        $borderCard = 'border-danger';
        $warnaIkon = 'text-danger';
        $ikon = 'bi-x-circle-fill';
        $badgeClass = 'bg-danger';
        $labelStatus = 'Batal';
    } elseif ($reservasi->status_reservasi === 'Expired') {
        $judulHalaman = 'Reservasi Kedaluwarsa';
        $deskripsi = 'Batas waktu pembayaran DP 15 menit telah habis sehingga reservasi ini otomatis dibatalkan.';
        $borderCard = 'border-secondary';
        $warnaIkon = 'text-secondary';
        $ikon = 'bi-clock-history';
        $badgeClass = 'bg-secondary';
        $labelStatus = 'Expired';
    } else {
        $judulHalaman = 'Kartu Booking Reservasi';
        $deskripsi = 'Berikut rincian reservasi kamar Anda.';
        $borderCard = 'border-primary';
        $warnaIkon = 'text-primary';
        $ikon = 'bi-receipt';
        $badgeClass = 'bg-warning text-dark';
        $labelStatus = $reservasi->status_reservasi;
    }
@endphp

<div class="row justify-content-center py-3">
    <div class="col-lg-7">
        <div class="card shadow-sm {{ $borderCard }}">
            <div class="card-body p-4 text-center">
                <div class="{{ $warnaIkon }} mb-2" style="font-size: 3.25rem;">
                    <i class="bi {{ $ikon }}"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">{{ $judulHalaman }}</h1>
                <p class="text-muted small mb-4">
                    {{ $deskripsi }}
                </p>

                <div class="border rounded bg-light p-3 text-start mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <span class="text-muted small">Kode Booking</span>
                        <span class="badge bg-primary fs-6">{{ $reservasi->kode_booking }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Nama Pemesan</span>
                        <strong>{{ $reservasi->tamu->nama_lengkap ?? '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Check-In / Check-Out</span>
                        <strong>{{ $reservasi->tgl_checkin_rencana }} s/d {{ $reservasi->tgl_checkout_rencana }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Kamar Dipesan</span>
                        <span>
                            @foreach ($reservasi->detailReservasi as $d)
                                <span class="badge bg-white text-dark border">
                                    Kamar {{ $d->kamar->nomor_kamar ?? '-' }} ({{ $d->kamar->tipeKamar->nama_tipe ?? '-' }})
                                </span>
                            @endforeach
                        </span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Total Harga Kamar</span>
                        <span>{{ numberToRupiah($reservasi->total_harga_kamar) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small text-primary mb-1">
                        <span>DP ({{ $persenDp }}%) yang Dibayarkan</span>
                        <strong>{{ numberToRupiah($reservasi->nominal_bayar_awal) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Sisa Pelunasan saat Check-In</span>
                        <span>{{ numberToRupiah($reservasi->sisa_tagihan_kamar) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="text-muted small">Status Reservasi</span>
                        <span class="badge {{ $badgeClass }}">{{ $labelStatus }}</span>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                    <a href="{{ route('katalog') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-house"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('reservasi.saya') }}" class="btn btn-primary">
                        <i class="bi bi-clock-history"></i> Cek Riwayat Reservasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
