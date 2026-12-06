@extends('layouts.app')

@section('title', 'Proses Check-In')

@section('content')
<div class="container-fluid">
    {{-- Pencarian Reservasi Siap Check-In --}}
    <form method="GET" action="{{ route('check-in.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari kode booking, nama tamu, atau NIK..." value="{{ $search }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if ($search)
                <a href="{{ route('check-in.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    {{-- Tabel 1: Antrean Reservasi Confirmed (Siap Check-In) --}}
    <div class="card mb-4">
        <div class="card-header">
            <strong>Antrean Reservasi Siap Check-In (Status: Confirmed)</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Tamu</th>
                            <th>Jalur</th>
                            <th>Rencana Menginap</th>
                            <th>Kamar</th>
                            <th>Status Bayar</th>
                            <th>Sisa Tagihan Kamar</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siapCheckIn as $r)
                            <tr>
                                <td><strong>{{ $r->kode_booking }}</strong></td>
                                <td>
                                    {{ $r->tamu->nama_lengkap ?? '-' }}<br>
                                    <span class="text-muted small">{{ $r->tamu->nik_ktp ?? '-' }}</span>
                                </td>
                                <td>{{ $r->channel->nama_channel ?? '-' }}</td>
                                <td class="small">{{ $r->tgl_checkin_rencana }} s/d {{ $r->tgl_checkout_rencana }}</td>
                                <td>
                                    @foreach ($r->detailReservasi as $d)
                                        <span class="badge bg-light text-dark border">
                                            {{ $d->kamar->nomor_kamar ?? '-' }} ({{ $d->kamar->tipeKamar->nama_tipe ?? '-' }})
                                        </span>
                                    @endforeach
                                </td>
                                <td>
                                    @if ($r->status_bayar_kamar === 'Lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $r->status_bayar_kamar }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong class="{{ $r->sisa_tagihan_kamar > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ numberToRupiah($r->sisa_tagihan_kamar) }}
                                    </strong>
                                </td>
                                <td>
                                    <a href="{{ route('check-in.create', $r->id_reservasi) }}" class="btn btn-primary btn-sm">
                                        Proses Check-In
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3 text-muted">
                                    Tidak ada reservasi berstatus Confirmed yang menunggu Check-In.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tabel 2: Riwayat Check-In --}}
    <div class="card">
        <div class="card-header">
            <strong>Riwayat Check-In</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Tamu</th>
                            <th>Kamar</th>
                            <th>Waktu Check-In</th>
                            <th>Pelunasan Kamar</th>
                            <th>Dokumen Jaminan</th>
                            <th>Status Jaminan</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatCheckIn as $ci)
                            <tr>
                                <td><strong>{{ $ci->reservasi->kode_booking ?? '-' }}</strong></td>
                                <td>{{ $ci->reservasi->tamu->nama_lengkap ?? '-' }}</td>
                                <td>
                                    @foreach ($ci->reservasi->detailReservasi ?? [] as $d)
                                        <span class="badge bg-light text-dark border">{{ $d->kamar->nomor_kamar ?? '-' }}</span>
                                    @endforeach
                                </td>
                                <td class="small">{{ $ci->waktu_checkin_aktual }}</td>
                                <td class="small">
                                    {{ numberToRupiah($ci->nominal_pelunasan_kamar) }}
                                    @if ($ci->metodePelunasan)
                                        <br><span class="text-muted">via {{ $ci->metodePelunasan->nama_metode }}</span>
                                    @else
                                        <br><span class="text-muted">(Lunas saat pesan)</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ $ci->jenis_dokumen_jaminan }}<br>
                                    <span class="text-muted">{{ $ci->nomor_dokumen_jaminan }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $ci->status_jaminan === 'Ditahan' ? 'bg-warning text-dark' : 'bg-success' }}">
                                        {{ $ci->status_jaminan }}
                                    </span>
                                </td>
                                <td class="small">{{ $ci->pegawai->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3 text-muted">Belum ada riwayat Check-In.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $riwayatCheckIn->links() }}
    </div>
</div>
@endsection
