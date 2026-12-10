@extends('layouts.app')

@section('title', 'Form Check-In Tamu')

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Ringkasan Reservasi --}}
        <div class="col-md-5 mb-3">
            <div class="card">
                <div class="card-header"><strong>Ringkasan Reservasi</strong></div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" width="42%">Kode Booking</td>
                            <td><strong>{{ $reservasi->kode_booking }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jalur Reservasi</td>
                            <td>{{ $reservasi->channel->nama_channel ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama Tamu</td>
                            <td>{{ $reservasi->tamu->nama_lengkap ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">NIK KTP</td>
                            <td>{{ $reservasi->tamu->nik_ktp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. HP</td>
                            <td>{{ $reservasi->tamu->no_hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Menginap</td>
                            <td>{{ $reservasi->tgl_checkin_rencana }} s/d {{ $reservasi->tgl_checkout_rencana }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kamar</td>
                            <td>
                                @foreach ($reservasi->detailReservasi as $d)
                                    <div>
                                        <strong>Kamar {{ $d->kamar->nomor_kamar ?? '-' }}</strong>
                                        ({{ $d->kamar->tipeKamar->nama_tipe ?? '-' }})
                                        — {{ numberToRupiah($d->subtotal) }}
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <div class="d-flex justify-content-between small mb-1">
                        <span>Total Biaya Kamar:</span>
                        <strong>{{ numberToRupiah($reservasi->total_harga_kamar) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Sudah Dibayar (Awal):</span>
                        <span>{{ numberToRupiah($reservasi->nominal_bayar_awal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between fs-6 mt-2 pt-2 border-top">
                        <strong>Sisa Wajib Dilunasi:</strong>
                        <strong class="{{ $reservasi->sisa_tagihan_kamar > 0 ? 'text-danger' : 'text-success' }}">
                            {{ numberToRupiah($reservasi->sisa_tagihan_kamar) }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Pelunasan & Jaminan KTP --}}
        <div class="col-md-7 mb-3">
            <div class="card">
                <div class="card-header"><strong>Konfirmasi Pelunasan & Jaminan Dokumen</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('check-in.store', $reservasi->id_reservasi) }}">
                        @csrf

                        @if ((int) $reservasi->sisa_tagihan_kamar > 0)
                            @php
                                $persenSisa = $reservasi->total_harga_kamar > 0
                                    ? (int) round(($reservasi->sisa_tagihan_kamar / $reservasi->total_harga_kamar) * 100)
                                    : max(0, 100 - (int) ($reservasi->channel->persen_bayar_awal ?? 30));
                            @endphp
                            <div class="alert alert-warning">
                                <strong>Pelunasan Sisa Kamar ({{ $persenSisa }}%):</strong>
                                Tamu wajib melunasi sebesar <strong>{{ numberToRupiah($reservasi->sisa_tagihan_kamar) }}</strong> sebelum kunci kamar diserahkan.
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Metode Pelunasan Sisa Tagihan</label>
                                <select name="id_metode_pelunasan"
                                        class="form-select @error('id_metode_pelunasan') is-invalid @enderror" required>
                                    <option value="">-- Pilih Metode Pelunasan --</option>
                                    @foreach ($metodes as $m)
                                        <option value="{{ $m->id_metode }}" {{ old('id_metode_pelunasan') == $m->id_metode ? 'selected' : '' }}>
                                            {{ $m->nama_metode }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_metode_pelunasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @else
                            <div class="alert alert-success">
                                <strong>Biaya Kamar Sudah Lunas 100%</strong> (Walk-in). Tidak perlu pembayaran tambahan saat Check-In.
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jenis Dokumen Jaminan</label>
                                <select name="jenis_dokumen_jaminan"
                                        class="form-select @error('jenis_dokumen_jaminan') is-invalid @enderror" required>
                                    @foreach (['KTP', 'SIM', 'Paspor'] as $dok)
                                        <option value="{{ $dok }}" {{ old('jenis_dokumen_jaminan', 'KTP') === $dok ? 'selected' : '' }}>
                                            {{ $dok }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_dokumen_jaminan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nomor Dokumen Jaminan (Asli Ditahan)</label>
                                <input type="text" name="nomor_dokumen_jaminan"
                                       class="form-control @error('nomor_dokumen_jaminan') is-invalid @enderror"
                                       value="{{ old('nomor_dokumen_jaminan', $reservasi->tamu->nik_ktp ?? '') }}" required>
                                @error('nomor_dokumen_jaminan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-text mb-3">
                            Saat tombol konfirmasi ditekan, status reservasi berubah menjadi <strong>Checked-In</strong>,
                            status kamar menjadi <strong>Terisi</strong>, jaminan berstatus <strong>Ditahan</strong>,
                            dan <strong>Folio Aktif</strong> otomatis dibuat untuk modul tagihan selama menginap.
                        </div>

                        <button type="submit" class="btn btn-success">
                            Konfirmasi Check-In & Buka Folio
                        </button>
                        <a href="{{ route('check-in.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
