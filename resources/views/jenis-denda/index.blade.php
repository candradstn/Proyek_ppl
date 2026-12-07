@extends('layouts.app')

@section('title', 'Master Jenis Denda')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0">Daftar Jenis Denda & Kerusakan</h5>
            <a href="{{ route('jenis-denda.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Jenis Denda
            </a>
        </div>

        <div class="card-body">
            {{-- Form Pencarian & Filter --}}
            <form method="GET" action="{{ route('jenis-denda.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           class="form-control form-control-sm"
                           placeholder="Cari nama item pelanggaran atau kerusakan...">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <option value="Pelanggaran" {{ $kategori === 'Pelanggaran' ? 'selected' : '' }}>Pelanggaran</option>
                        <option value="Kerusakan" {{ $kategori === 'Kerusakan' ? 'selected' : '' }}>Kerusakan</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary btn-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if ($search || $kategori)
                        <a href="{{ route('jenis-denda.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Item</th>
                            <th style="width: 150px;">Kategori</th>
                            <th style="width: 180px;">Nominal Denda</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jenisDenda as $index => $item)
                            <tr>
                                <td>{{ $jenisDenda->firstItem() + $index }}</td>
                                <td class="fw-semibold">{{ $item->nama_item }}</td>
                                <td>
                                    @if ($item->kategori === 'Pelanggaran')
                                        <span class="badge text-bg-warning">Pelanggaran</span>
                                    @else
                                        <span class="badge text-bg-danger">Kerusakan</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($item->nominal_denda, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('jenis-denda.edit', $item->id_jenis_denda) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>
                                    <form action="{{ route('jenis-denda.destroy', $item->id_jenis_denda) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus jenis denda ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Data jenis denda belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($jenisDenda->hasPages())
            <div class="card-footer">
                {{ $jenisDenda->links() }}
            </div>
        @endif
    </div>
@endsection
