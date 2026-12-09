@extends('layouts.app')

@section('title', 'Rincian Folio')

@section('content')
<div class="mb-3">
    @if (session('user_role') == 'resepsionis')
        <a href="{{ route('folio.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('checkout.show', $folio->id_folio) }}"
           class="btn btn-success">
            Lanjut ke Check-Out
        </a>
    @else
        <a href="{{ route('cleaning.inspection') }}" class="btn btn-secondary">
            Kembali ke Inspeksi
        </a>
    @endif
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Tamu</h3>
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $reservasi->tamu->nama_lengkap }}</p>
                <p><strong>Kode Booking:</strong> {{ $reservasi->kode_booking }}</p>
                <p class="mb-0"><strong>Kamar:</strong>
                    @foreach ($reservasi->detailReservasi as $detail)
                        {{ $detail->kamar->nomor_kamar }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Ringkasan Tagihan</h3>
            </div>
            <div class="card-body">
                <p>Biaya kamar:
                    Rp {{ number_format($folio->total_biaya_kamar, 0, ',', '.') }}
                </p>
                <p>Total denda:
                    Rp {{ number_format($folio->total_biaya_denda, 0, ',', '.') }}
                </p>
                <strong>Sisa tagihan:
                    Rp {{ number_format($folio->sisa_tagihan, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Temuan pada Folio</h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Temuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Dicatat oleh</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($folio->details as $detail)
                            <tr>
                                <td>{{ $detail->waktu_kejadian }}</td>
                                <td>{{ $detail->jenisDenda->nama_item }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                                <td>{{ $detail->pegawai->name }}</td>
                                <td>{{ $detail->catatan_kejadian ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada temuan atau denda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Tambah Temuan</h3>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-info">
                    Jika kamar aman, tidak perlu mengisi form ini. Isi hanya jika ada
                    pelanggaran atau kerusakan yang benar-benar ditemukan.
                </div>

                <form method="POST"
                      action="{{ route('folio.details.store', $folio->id_folio) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Jenis Temuan</label>
                        <select name="id_jenis_denda" class="form-select" required>
                            <option value="">-- Pilih jenis temuan --</option>
                            @foreach ($jenisDendas as $jenis)
                                <option value="{{ $jenis->id_jenis_denda }}">
                                    {{ $jenis->nama_item }} —
                                    Rp {{ number_format($jenis->nominal_denda, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_jenis_denda')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu Kejadian</label>
                        <input type="datetime-local" name="waktu_kejadian"
                               class="form-control"
                               value="{{ old('waktu_kejadian', now()->format('Y-m-d\TH:i')) }}"
                               required>
                        @error('waktu_kejadian')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" min="1"
                               value="{{ old('jumlah', 1) }}"
                               class="form-control" required>
                        @error('jumlah')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="catatan_kejadian" rows="3"
                                  class="form-control">{{ old('catatan_kejadian') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Temuan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
