@extends('layouts.app')

@section('title', 'Laporan Operasional & Pendapatan')

@section('content')
    {{-- Filter Periode Tanggal --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="tanggal_mulai" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                    <input type="date"
                           id="tanggal_mulai"
                           name="tanggal_mulai"
                           value="{{ $tanggalMulai }}"
                           class="form-control form-control-sm @error('tanggal_mulai') is-invalid @enderror">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_selesai" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                    <input type="date"
                           id="tanggal_selesai"
                           name="tanggal_selesai"
                           value="{{ $tanggalSelesai }}"
                           class="form-control form-control-sm @error('tanggal_selesai') is-invalid @enderror">
                    @error('tanggal_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-funnel"></i> Tampilkan Laporan
                    </button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">
                        Reset Bulan Ini
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm ms-md-auto">
                        <i class="bi bi-printer"></i> Cetak Halaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Kartu Ringkasan KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Pendapatan Keseluruhan</div>
                    <h4 class="fw-bold mb-0 mt-1">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</h4>
                    <small class="text-muted">{{ $ringkasan['total_checkout'] }} transaksi check-out</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Pendapatan Sewa Kamar</div>
                    <h4 class="fw-bold mb-0 mt-1">Rp {{ number_format($ringkasan['total_kamar'], 0, ',', '.') }}</h4>
                    <small class="text-muted">Akumulasi biaya kamar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Pendapatan Denda Folio</div>
                    <h4 class="fw-bold mb-0 mt-1">Rp {{ number_format($ringkasan['total_denda'], 0, ',', '.') }}</h4>
                    <small class="text-muted">Pelanggaran & kerusakan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Kamar Selesai Dibersihkan</div>
                    <h4 class="fw-bold mb-0 mt-1">{{ $ringkasan['total_cleaning'] }} Kamar</h4>
                    <small class="text-muted">Unit selesai oleh Housekeeping</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel 1: Pendapatan per Channel Reservasi --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                1. Rekapitulasi Pendapatan per Channel Reservasi
                <small class="text-muted fw-normal">
                    ({{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }})
                </small>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Channel Reservasi</th>
                            <th style="width: 130px;">Skema Bayar</th>
                            <th class="text-center" style="width: 150px;">Jumlah Check-Out</th>
                            <th class="text-end">Total Biaya Kamar</th>
                            <th class="text-end">Total Denda Folio</th>
                            <th class="text-end">Total Keseluruhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapChannel as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $row->nama_channel }}</td>
                                <td>
                                    @if ($row->skema_bayar_awal === 'Lunas')
                                        <span class="badge text-bg-success">Lunas</span>
                                    @else
                                        <span class="badge text-bg-primary">DP</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $row->jumlah_checkout }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_kamar, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_denda, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3 text-muted">Belum ada data channel reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($rekapChannel->isNotEmpty())
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="3" class="text-end">TOTAL</td>
                                <td class="text-center">{{ $ringkasan['total_checkout'] }}</td>
                                <td class="text-end">Rp {{ number_format($ringkasan['total_kamar'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($ringkasan['total_denda'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Tabel 2: Rekap Pelanggaran & Kerusakan --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">2. Rekapitulasi Pelanggaran & Kerusakan Kamar</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Item Denda</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Kejadian</th>
                                    <th class="text-center">Total Unit</th>
                                    <th class="text-end">Subtotal Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekapDenda as $index => $denda)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ $denda->nama_item }}</td>
                                        <td>
                                            @if ($denda->kategori === 'Pelanggaran')
                                                <span class="badge text-bg-warning">Pelanggaran</span>
                                            @else
                                                <span class="badge text-bg-danger">Kerusakan</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $denda->frekuensi_kejadian }}x</td>
                                        <td class="text-center">{{ $denda->total_unit }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($denda->total_nominal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            Tidak ada catatan denda pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if ($rekapDenda->isNotEmpty())
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td colspan="4" class="text-end">TOTAL DENDA</td>
                                        <td class="text-center">{{ $rekapDenda->sum('total_unit') }}</td>
                                        <td class="text-end">Rp {{ number_format($rekapDenda->sum('total_nominal'), 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel 3: Kinerja Housekeeping --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">3. Kinerja Pembersihan Housekeeping</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Nama Petugas HK</th>
                                    <th class="text-center">Kamar Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekapHousekeeping as $index => $hk)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $hk->name }}</div>
                                            <small class="text-muted">{{ $hk->email }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge text-bg-success fs-6">{{ $hk->total_kamar_dibersihkan }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">
                                            Belum ada pembersihan selesai pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if ($rekapHousekeeping->isNotEmpty())
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td colspan="2" class="text-end">TOTAL KAMAR</td>
                                        <td class="text-center">{{ $ringkasan['total_cleaning'] }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
