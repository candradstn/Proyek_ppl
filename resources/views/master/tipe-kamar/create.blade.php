@extends('layouts.app')

@section('title', 'Tambah Tipe Kamar')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Tambah Tipe Kamar</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tipe-kamar.store') }}">
                @csrf
                @include('master.tipe-kamar._form')
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('tipe-kamar.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
