@extends('layouts.app')

@section('title', 'Tambah Metode Pembayaran')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('metode-pembayaran.store') }}">
            @csrf
            @include('master.metode-pembayaran._form')

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('metode-pembayaran.index') }}"
               class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
