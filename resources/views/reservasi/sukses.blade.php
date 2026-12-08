@extends('layouts.public')

@section('title', 'Reservasi Berhasil Dikirim')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-7">
        <div class="card shadow-sm border-success">
            <div class="card-body p-4 text-center">
                <div class="text-success mb-2" style="font-size: 3.25rem;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Reservasi Berhasil Dikirim!</h1>
                <p class="text-muted small mb-4">
                    Bukti pembayaran DP 30% Anda telah diterima. Resepsionis akan segera memverifikasi pembayaran Anda.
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
                        <span>DP (30%) yang Dibayarkan</span>
                        <strong>{{ numberToRupiah($reservasi->nominal_bayar_awal) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Sisa Pelunasan saat Check-In</span>
                        <span>{{ numberToRupiah($reservasi->sisa_tagihan_kamar) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="text-muted small">Status Reservasi</span>
                        <span class="badge bg-warning text-dark">{{ $reservasi->status_reservasi }} (Menunggu Verifikasi DP)</span>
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
