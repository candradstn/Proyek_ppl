@extends('layouts.app')

@section('title', 'Data Tamu')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Data Tamu</h3>
        <a href="{{ route('tamu.create') }}" class="btn btn-primary btn-sm">+ Tambah Tamu</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('tamu.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari NIK, nama, no HP, atau email..." value="{{ $search }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if ($search)
                <a href="{{ route('tamu.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>NIK KTP</th>
                        <th>Nama Lengkap</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Akun Web</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $tamu)
                        <tr>
                            <td>{{ $tamu->nik_ktp }}</td>
                            <td><strong>{{ $tamu->nama_lengkap }}</strong></td>
                            <td>{{ $tamu->no_hp }}</td>
                            <td>{{ $tamu->email ?? '-' }}</td>
                            <td>
                                @if ($tamu->user_id)
                                    <span class="badge bg-success">Online</span>
                                @else
                                    <span class="badge bg-secondary">Walk-in</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tamu.edit', $tamu->id_tamu) }}" class="btn btn-warning btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('tamu.destroy', $tamu->id_tamu) }}"
                                      class="d-inline" onsubmit="return confirm('Yakin hapus data tamu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">Data tamu tidak ditemukan.</td>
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
