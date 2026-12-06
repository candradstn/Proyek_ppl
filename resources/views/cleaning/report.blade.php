@extends('layouts.app')

@section('title', 'Laporan Pelanggaran Kamar')

@section('content')
    <div class="mb-3">
        <a href="{{ route('cleaning.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Kamar
        </a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Kamar</h3>
                </div>

                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nomor Kamar</dt>
                        <dd class="col-sm-7">
                            {{ $kamar->nomor_kamar ?? 'Belum dipilih' }}
                        </dd>

                        <dt class="col-sm-5">Lantai</dt>
                        <dd class="col-sm-7">
                            {{ $kamar->lantai ?? '—' }}
                        </dd>

                        <dt class="col-sm-5">Folio Aktif</dt>
                        <dd class="col-sm-7">
                            {{ $folio->id_folio ?? 'Belum tersedia' }}
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="alert alert-info mt-3">
                Catat hanya pelanggaran yang benar-benar ditemukan saat pemeriksaan kamar.
                Kamar yang perlu dibersihkan tidak otomatis berarti ada denda.
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Laporan</h3>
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

                    <form method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="id_jenis_denda" class="form-label">
                                Jenis Pelanggaran atau Kerusakan
                            </label>

                            <select
                                id="id_jenis_denda"
                                name="id_jenis_denda"
                                class="form-select @error('id_jenis_denda') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih jenis denda --</option>

                                @forelse ($jenisDendas ?? [] as $jenis)
                                    <option
                                        value="{{ $jenis->id_jenis_denda }}"
                                        @selected(old('id_jenis_denda') == $jenis->id_jenis_denda)
                                    >
                                        {{ $jenis->nama_item }}
                                        ({{ $jenis->kategori }}) —
                                        Rp {{ number_format($jenis->nominal_denda, 0, ',', '.') }}
                                    </option>
                                @empty
                                    <option value="" disabled>
                                        Data jenis denda belum tersedia
                                    </option>
                                @endforelse
                            </select>

                            @error('id_jenis_denda')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="waktu_kejadian" class="form-label">
                                    Waktu Kejadian
                                </label>
                                <input
                                    id="waktu_kejadian"
                                    type="datetime-local"
                                    name="waktu_kejadian"
                                    value="{{ old('waktu_kejadian', now()->format('Y-m-d\TH:i')) }}"
                                    class="form-control @error('waktu_kejadian') is-invalid @enderror"
                                    required
                                >
                                @error('waktu_kejadian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input
                                    id="jumlah"
                                    type="number"
                                    name="jumlah"
                                    min="1"
                                    step="1"
                                    value="{{ old('jumlah', 1) }}"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    required
                                >
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_kejadian" class="form-label">
                                Keterangan
                            </label>
                            <textarea
                                id="catatan_kejadian"
                                name="catatan_kejadian"
                                rows="4"
                                class="form-control @error('catatan_kejadian') is-invalid @enderror"
                                placeholder="Jelaskan kondisi atau pelanggaran yang ditemukan"
                            >{{ old('catatan_kejadian') }}</textarea>
                            @error('catatan_kejadian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="button" class="btn btn-primary" disabled>
                            <i class="bi bi-save me-1"></i>
                            Simpan Laporan
                        </button>
                        <span class="text-body-secondary ms-2">
                            Menunggu route penyimpanan dari backend.
                        </span>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
