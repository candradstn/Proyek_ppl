@extends('layouts.app')

@section('title', 'Tambah Channel Reservasi')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-header">
            <h5 class="card-title mb-0">Form Tambah Channel Reservasi</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('channel-reservasi.store') }}" method="POST">
                @csrf
                @include('channel-reservasi._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('channel-reservasi.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
