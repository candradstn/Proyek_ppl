@extends('layouts.app')

@section('title', 'Ubah Tipe Kamar')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Ubah Tipe Kamar</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tipe-kamar.update', $tipe->id_tipe) }}">
                @csrf
                @method('PUT')
                @include('master.tipe-kamar._form')
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('tipe-kamar.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
