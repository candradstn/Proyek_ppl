@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('kamar.store') }}" enctype="multipart/form-data">
            @csrf
            @include('master.kamar._form')

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
