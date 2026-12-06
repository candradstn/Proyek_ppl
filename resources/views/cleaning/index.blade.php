@extends('layouts.app')

@section('title', 'Dashboard Housekeeping')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kamar Perlu Dibersihkan</h3>
        </div>

        <div class="card-body">
            <p class="text-body-secondary">
                Daftar kamar yang perlu dibersihkan setelah tamu check-out.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Nomor Kamar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" class="text-center text-body-secondary">
                                Belum ada data kamar.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
