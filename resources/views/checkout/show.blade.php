@extends('layouts.app')

@section('title', 'Check-Out Tamu')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ringkasan Tagihan Akhir</h3>
    </div>

    <div class="card-body">
        <p><strong>Nama tamu:</strong> {{ $reservasi->tamu->nama_lengkap }}</p>
        <p><strong>Kode booking:</strong> {{ $reservasi->kode_booking }}</p>

        <hr>

        <p>Biaya kamar:
            Rp {{ number_format($folio->total_biaya_kamar, 0, ',', '.') }}
        </p>
        <p>Total denda:
            Rp {{ number_format($folio->total_biaya_denda, 0, ',', '.') }}
        </p>
        <p><strong>Total keseluruhan:
            Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
        </strong></p>
        <p class="text-danger"><strong>Sisa yang harus dibayar:
            Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
        </strong></p>

        <div class="table-responsive mb-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item Denda</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($folio->details as $detail)
                        <tr>
                            <td>{{ $detail->jenisDenda->nama_item }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                            <td>{{ $detail->catatan_kejadian ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Tidak ada denda pada Folio.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('checkout.store', $folio->id_folio) }}">
            @csrf

            @if ($sisaTagihan > 0)
                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="id_metode_bayar_akhir"
                            class="form-select" required>
                        <option value="">-- Pilih metode pembayaran --</option>
                        @foreach ($metodePembayaran as $metode)
                            <option value="{{ $metode->id_metode }}">
                                {{ $metode->nama_metode }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_metode_bayar_akhir')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Catatan Check-Out</label>
                <textarea name="catatan_checkout" rows="3"
                          class="form-control">{{ old('catatan_checkout') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Selesaikan Check-Out
            </button>
        </form>
    </div>
</div>
@endsection
