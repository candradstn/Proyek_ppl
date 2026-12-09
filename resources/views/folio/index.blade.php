@extends('layouts.app')

@section('title', 'Folio Aktif')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Folio Tamu yang Sedang Menginap</h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Nama Tamu</th>
                    <th>Kamar</th>
                    <th>Total Denda</th>
                    <th>Sisa Tagihan</th>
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
                            @foreach ($reservasi->detailReservasi as $detail)
                                {{ $detail->kamar->nomor_kamar }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </td>
                        <td>
                            Rp {{ number_format($folio->total_biaya_denda, 0, ',', '.') }}
                        </td>
                        <td>
                            Rp {{ number_format($folio->sisa_tagihan, 0, ',', '.') }}
                        </td>
                        <td>
                            <a href="{{ route('folio.show', $folio->id_folio) }}"
                               class="btn btn-outline-primary btn-sm">
                                Rincian
                            </a>

                            <a href="{{ route('checkout.show', $folio->id_folio) }}"
                               class="btn btn-success btn-sm">
                                Check-Out
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada Folio aktif.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
