@extends('layouts.app')

@section('title', 'Cleaning Kamar (Housekeeping)')

@section('content')
    @php
        $isHousekeeper = strtolower((string) session('user_role')) === 'housekeeper';
    @endphp

    {{-- Kartu Ringkasan --}}
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card border-start border-danger border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Menunggu Dibersihkan (Kotor)</div>
                        <h3 class="mb-0 fw-bold">{{ $jumlahMenunggu }}</h3>
                    </div>
                    <i class="bi bi-exclamation-circle fs-1 text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-warning border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Sedang Dibersihkan</div>
                        <h3 class="mb-0 fw-bold">{{ $jumlahDikerjakan }}</h3>
                    </div>
                    <i class="bi bi-stars fs-1 text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-success border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Selesai Hari Ini</div>
                        <h3 class="mb-0 fw-bold">{{ $jumlahSelesaiHariIni }}</h3>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Antrean Aktif --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Daftar Kamar Perlu Pembersihan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kamar</th>
                            <th>Tipe & Lantai</th>
                            <th>Status Kamar</th>
                            <th>Status Cleaning</th>
                            <th>Petugas HK</th>
                            <th>Waktu Mulai</th>
                            @if ($isHousekeeper)
                                <th style="width: 340px;">Aksi Housekeeper</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antrean as $item)
                            <tr>
                                <td class="fw-bold">{{ $item->kamar->nomor_kamar }}</td>
                                <td>
                                    {{ $item->kamar->tipeKamar->nama_tipe ?? '-' }}
                                    <small class="text-muted d-block">Lantai {{ $item->kamar->lantai }}</small>
                                </td>
                                <td>
                                    @if ($item->kamar->status_kamar === 'Kotor')
                                        <span class="badge text-bg-danger">Kotor</span>
                                    @else
                                        <span class="badge text-bg-warning">Sedang Dibersihkan</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->status_cleaning === 'Menunggu')
                                        <span class="badge text-bg-secondary">Menunggu</span>
                                    @else
                                        <span class="badge text-bg-info">Sedang Dikerjakan</span>
                                    @endif
                                </td>
                                <td>{{ $item->pegawaiHk->name ?? '-' }}</td>
                                <td>
                                    {{ $item->waktu_mulai ? \Carbon\Carbon::parse($item->waktu_mulai)->format('d/m/Y H:i') : '-' }}
                                </td>

                                @if ($isHousekeeper)
                                    <td>
                                        @if ($item->status_cleaning === 'Menunggu')
                                            <div class="d-flex flex-wrap gap-2">
                                                <form action="{{ route('cleaning-kamar.mulai', $item->id_cleaning) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-play-fill"></i> Mulai Bersihkan
                                                    </button>
                                                </form>

                                                @if (Route::has('folio.detail.create'))
                                                    <a href="{{ route('folio.detail.create', ['checkout_id' => $item->id_checkout]) }}"
                                                       class="btn btn-outline-danger btn-sm">
                                                        <i class="bi bi-receipt"></i> Lapor Denda Folio
                                                    </a>
                                                @endif
                                            </div>
                                        @elseif ($item->status_cleaning === 'Sedang Dikerjakan')
                                            <form action="{{ route('cleaning-kamar.selesai', $item->id_cleaning) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm">
                                                    <input type="text"
                                                           name="catatan_kondisi_kamar"
                                                           class="form-control @error('catatan_kondisi_kamar') is-invalid @enderror"
                                                           placeholder="Catatan kondisi (opsional)...">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="bi bi-check-lg"></i> Selesai
                                                    </button>
                                                </div>
                                                @error('catatan_kondisi_kamar')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isHousekeeper ? 7 : 6 }}" class="text-center py-4 text-muted">
                                    Semua kamar dalam keadaan bersih dan siap huni.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Selesai --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Riwayat Pembersihan Selesai</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kamar</th>
                            <th>Tipe</th>
                            <th>Petugas HK</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Catatan Kondisi Kamar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->kamar->nomor_kamar }}</td>
                                <td>{{ $row->kamar->tipeKamar->nama_tipe ?? '-' }}</td>
                                <td>{{ $row->pegawaiHk->name ?? '-' }}</td>
                                <td>{{ $row->waktu_mulai ? \Carbon\Carbon::parse($row->waktu_mulai)->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $row->waktu_selesai ? \Carbon\Carbon::parse($row->waktu_selesai)->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $row->catatan_kondisi_kamar ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Belum ada riwayat pembersihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($riwayat->hasPages())
            <div class="card-footer">
                {{ $riwayat->links() }}
            </div>
        @endif
    </div>
@endsection
