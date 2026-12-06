@extends('layouts.app')

@section('title', 'Inspeksi Check-Out')

@section('content')
    <div class="alert alert-warning">
        Periksa kamar dan catat pelanggaran sebelum Resepsionis menyelesaikan Check-Out.
        Jika tidak ada pelanggaran, jangan tambahkan denda.
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Kamar Menunggu Pemeriksaan</h3>

            <a href="{{ route('cleaning.report.preview') }}"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye me-1"></i>
                Pratinjau Form Laporan
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Nomor Kamar</th>
                            <th>Nama Tamu</th>
                            <th>Jadwal Check-Out</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kamarMenungguInspeksi as $item)
                            <tr>
                                <td>{{ $item->nomor_kamar ?? '-' }}</td>
                                <td>{{ $item->nama_tamu ?? '-' }}</td>
                                <td>{{ $item->jadwal_checkout ?? '-' }}</td>
                                <td>
                                    <span class="badge text-bg-warning">
                                        Menunggu Pemeriksaan
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('cleaning.report.preview') }}"
                                       class="btn btn-primary btn-sm">
                                        Periksa Kamar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary">
                                    Belum ada kamar yang menunggu inspeksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
