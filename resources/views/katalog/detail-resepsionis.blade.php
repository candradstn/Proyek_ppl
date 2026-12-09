@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
    @include('katalog._detail')
@endsection
