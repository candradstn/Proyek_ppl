@extends('layouts.app')

@section('title', 'Tambah Jenis Denda')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-header">
            <h5 class="card-title mb-0">Form Tambah Jenis Denda</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('jenis-denda.store') }}" method="POST">
                @csrf
                @include('jenis-denda._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('jenis-denda.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
