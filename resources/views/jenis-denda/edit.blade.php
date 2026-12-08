@extends('layouts.app')

@section('title', 'Ubah Jenis Denda')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-header">
            <h5 class="card-title mb-0">Form Ubah Jenis Denda</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('jenis-denda.update', $item->id_jenis_denda) }}" method="POST">
                @csrf
                @method('PUT')
                @include('jenis-denda._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Perbarui
                    </button>
                    <a href="{{ route('jenis-denda.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
