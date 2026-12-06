@extends('layouts.app')

@section('title', 'Master Channel Reservasi')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0">Daftar Channel Reservasi</h5>
            <a href="{{ route('channel-reservasi.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Channel
            </a>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('channel-reservasi.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           class="form-control form-control-sm"
                           placeholder="Cari nama channel reservasi...">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary btn-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if ($search)
                        <a href="{{ route('channel-reservasi.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Channel</th>
                            <th style="width: 170px;">Skema Bayar Awal</th>
                            <th style="width: 170px;">Persentase Awal</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($channels as $index => $channel)
                            <tr>
                                <td>{{ $channels->firstItem() + $index }}</td>
                                <td class="fw-semibold">{{ $channel->nama_channel }}</td>
                                <td>
                                    @if ($channel->skema_bayar_awal === 'Lunas')
                                        <span class="badge text-bg-success">Lunas</span>
                                    @else
                                        <span class="badge text-bg-primary">DP</span>
                                    @endif
                                </td>
                                <td>{{ $channel->persen_bayar_awal }}%</td>
                                <td>
                                    <a href="{{ route('channel-reservasi.edit', $channel->id_channel) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>
                                    <form action="{{ route('channel-reservasi.destroy', $channel->id_channel) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus channel reservasi ini?')">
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
                                    Data channel reservasi belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($channels->hasPages())
            <div class="card-footer">
                {{ $channels->links() }}
            </div>
        @endif
    </div>
@endsection
