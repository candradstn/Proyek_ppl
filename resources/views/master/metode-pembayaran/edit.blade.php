@extends('layouts.app')

@section('title', 'Ubah Metode Pembayaran')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST"
              action="{{ route('metode-pembayaran.update', $metodePembayaran->id_metode) }}">
            @csrf
            @method('PUT')
            @include('master.metode-pembayaran._form')

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('metode-pembayaran.index') }}"
               class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
