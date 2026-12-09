@extends('layouts.app')

@section('title', 'Data Kamar')

@section('content')
<div class="mb-3">
    <a href="{{ route('kamar.create') }}" class="btn btn-primary">
        + Tambah Kamar
    </a>
</div>

<form method="GET" action="{{ route('kamar.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control"
               placeholder="Cari nomor atau status kamar"
               value="{{ $search }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if ($search)
            <a href="{{ route('kamar.index') }}"
               class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nomor</th>
                    <th>Tipe</th>
                    <th>Lantai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $kamar)
                    @php
                        if ($kamar->foto) {
                            $urlThumb = asset('storage/' . $kamar->foto);
                        } else {
                            $urlThumb = asset('images/kamar/standart.jpg');
                        }
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $urlThumb }}"
                                 alt="Foto kamar {{ $kamar->nomor_kamar }}"
                                 class="rounded border"
                                 style="width: 64px; height: 44px; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ asset('images/kamar/standart.jpg') }}';">
                        </td>
                        <td>{{ $kamar->nomor_kamar }}</td>
                        <td>{{ $kamar->tipeKamar->nama_tipe ?? '-' }}</td>
                        <td>{{ $kamar->lantai }}</td>
                        <td>{{ $kamar->status_kamar }}</td>
                        <td>
                            <a href="{{ route('kamar.edit', $kamar->id_kamar) }}"
                               class="btn btn-warning btn-sm">Ubah</a>

                            <form method="POST"
                                  action="{{ route('kamar.destroy', $kamar->id_kamar) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus kamar ini?')">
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
                        <td colspan="6" class="text-center">
                            Data kamar tidak ditemukan.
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
