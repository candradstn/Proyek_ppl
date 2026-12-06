@extends('layouts.app')

@section('title', 'Data Tipe Kamar')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Data Tipe Kamar</h3>
        <a href="{{ route('tipe-kamar.create') }}" class="btn btn-primary btn-sm">+ Tambah Tipe Kamar</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('tipe-kamar.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari nama tipe atau fasilitas..." value="{{ $search }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if ($search)
                <a href="{{ route('tipe-kamar.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nama Tipe</th>
                        <th>Kapasitas</th>
                        <th>Harga / Malam</th>
                        <th>Jumlah Kamar</th>
                        <th>Fasilitas</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $t)
                        <tr>
                            <td><strong>{{ $t->nama_tipe }}</strong></td>
                            <td>{{ $t->kapasitas_tamu }} orang</td>
                            <td>{{ numberToRupiah($t->harga_per_malam) }}</td>
                            <td>{{ $t->kamar_count }} unit</td>
                            <td>{{ $t->fasilitas ?? '-' }}</td>
                            <td>
                                <a href="{{ route('tipe-kamar.edit', $t->id_tipe) }}" class="btn btn-warning btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('tipe-kamar.destroy', $t->id_tipe) }}"
                                      class="d-inline" onsubmit="return confirm('Yakin hapus tipe kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">Data tipe kamar tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $data->links() }}
    </div>
</div>
@endsection
