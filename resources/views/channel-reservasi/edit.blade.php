@extends('layouts.app')

@section('title', 'Ubah Channel Reservasi')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-header">
            <h5 class="card-title mb-0">Form Ubah Channel Reservasi</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('channel-reservasi.update', $channel->id_channel) }}" method="POST">
                @csrf
                @method('PUT')
                @include('channel-reservasi._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Perbarui
                    </button>
                    <a href="{{ route('channel-reservasi.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
