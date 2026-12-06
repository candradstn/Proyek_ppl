@extends('layouts.app')

@section('title', 'Ubah Tamu')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Ubah Data Tamu</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tamu.update', $tamu->id_tamu) }}">
                @csrf
                @method('PUT')
                @include('master.tamu._form')
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('tamu.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
