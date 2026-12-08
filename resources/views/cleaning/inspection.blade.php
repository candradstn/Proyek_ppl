@extends('layouts.app')

@section('title', 'Inspeksi Folio Aktif')

@section('content')
    <div class="alert alert-info">
        Pilih Folio tamu yang sedang menginap untuk memeriksa kamar.
        Catat temuan hanya jika ada pelanggaran atau kerusakan.
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Folio Aktif untuk Inspeksi</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Nama Tamu</th>
                        <th>Kamar</th>
                        <th>Total Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($folios as $folio)
                        @php
                            $reservasi = $folio->checkIn->reservasi;
                        @endphp

                        <tr>
                            <td>{{ $reservasi->kode_booking }}</td>
                            <td>{{ $reservasi->tamu->nama_lengkap }}</td>
                            <td>
                                @forelse ($reservasi->details as $detail)
                                    {{ $detail->kamar->nomor_kamar }}{{ !$loop->last ? ', ' : '' }}
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td>
                                Rp {{ number_format($folio->total_biaya_denda, 0, ',', '.') }}
                            </td>
                            <td>
                                <a href="{{ route('folio.show', $folio->id_folio) }}"
                                   class="btn btn-primary btn-sm">
                                    Periksa dan Catat Temuan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada Folio aktif. Folio muncul setelah tamu berhasil Check-In.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
