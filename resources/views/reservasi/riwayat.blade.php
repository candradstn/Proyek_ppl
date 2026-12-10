@extends('layouts.public')

@section('title', 'Riwayat Reservasi Saya')

@section('content')
<div class="mb-3">
    <h1 class="h4 mb-1">Riwayat Reservasi Saya</h1>
    <p class="text-muted small mb-0">Pantau status reservasi, pembayaran DP, dan rincian jadwal menginap Anda.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Tanggal In - Out</th>
                        <th>Kamar</th>
                        <th>Total Kamar</th>
                        <th>DP / Bayar Awal</th>
                        <th>Sisa Tagihan</th>
                        <th>Status Bayar</th>
                        <th>Status Reservasi</th>
                        <th class="text-end">Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                        @php
                            if ($r->status_reservasi === 'Confirmed') {
                                $badgeClass = 'bg-success';
                            } elseif ($r->status_reservasi === 'Pending') {
                                $badgeClass = 'bg-warning text-dark';
                            } elseif ($r->status_reservasi === 'Batal') {
                                $badgeClass = 'bg-danger';
                            } else {
                                $badgeClass = 'bg-secondary';
                            }
                        @endphp
                        <tr>
                            <td><strong>{{ $r->kode_booking }}</strong></td>
                            <td>{{ $r->tgl_checkin_rencana }} s/d {{ $r->tgl_checkout_rencana }}</td>
                            <td>
                                @foreach ($r->detailReservasi as $d)
                                    <span class="badge bg-light text-dark border">Kamar {{ $d->kamar->nomor_kamar ?? '-' }}</span>
                                @endforeach
                            </td>
                            <td>{{ numberToRupiah($r->total_harga_kamar) }}</td>
                            <td>{{ numberToRupiah($r->nominal_bayar_awal) }}</td>
                            <td>{{ numberToRupiah($r->sisa_tagihan_kamar) }}</td>
                            <td>{{ $r->status_bayar_kamar }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $r->status_reservasi }}</span></td>
                            <td class="text-end">
                                @if ($r->status_reservasi === 'Pending')
                                    <a href="{{ route('booking.bayar', $r->kode_booking) }}" class="btn btn-warning btn-sm">
                                        Lanjutkan Bayar DP
                                    </a>
                                @else
                                    <a href="{{ route('booking.sukses', $r->kode_booking) }}" class="btn btn-outline-primary btn-sm">
                                        Kartu Booking
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Belum ada riwayat reservasi. Silakan pilih kamar di <a href="{{ route('katalog') }}">Katalog Kamar</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
