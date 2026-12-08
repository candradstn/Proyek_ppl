@extends('layouts.app')

@section('title', 'Metode Pembayaran')

@section('content')
<div class="mb-3">
    <a href="{{ route('metode-pembayaran.create') }}" class="btn btn-primary">
        + Tambah Metode Pembayaran
    </a>
</div>

<form method="GET" action="{{ route('metode-pembayaran.index') }}"
      class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control"
               placeholder="Cari nama metode atau nomor rekening"
               value="{{ $search }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if ($search)
            <a href="{{ route('metode-pembayaran.index') }}"
               class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Metode</th>
                    <th>Nomor Rekening</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $metodePembayaran)
                    <tr>
                        <td>{{ $metodePembayaran->nama_metode }}</td>
                        <td>{{ $metodePembayaran->nomor_rekening ?? '-' }}</td>
                        <td>
                            <a href="{{ route('metode-pembayaran.edit', $metodePembayaran->id_metode) }}"
                               class="btn btn-warning btn-sm">Ubah</a>

                            <form method="POST"
                                  action="{{ route('metode-pembayaran.destroy', $metodePembayaran->id_metode) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus metode pembayaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">
                            Metode pembayaran tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection
