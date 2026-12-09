@extends('layouts.app')

@section('title', 'Ubah Kamar')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('kamar.update', $kamar->id_kamar) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('master.kamar._form')

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
