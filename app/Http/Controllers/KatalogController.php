<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'id_tipe' => 'nullable|integer',
            'kapasitas_tamu' => 'nullable|integer|min:1',
            'tanggal' => 'nullable|date|after_or_equal:today',
        ], [
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal minimal hari ini.',
        ]);

        $tanggalDipilih = $request->input('tanggal');

        if ($request->filled('tanggal')) {
            $tanggal = $tanggalDipilih;
            $hasExpiredCol = Schema::hasColumn('reservasi', 'expired_at');

            if ($hasExpiredCol) {
                Reservasi::where('status_reservasi', 'Pending')
                    ->whereNotNull('expired_at')
                    ->where('expired_at', '<=', now())
                    ->update(['status_reservasi' => 'Expired']);
            }

            $queryKamar = Kamar::with('tipeKamar')
                ->where('status_kamar', '!=', 'Maintenance');

            if ($tanggal <= now()->toDateString()) {
                $queryKamar->whereNotIn('status_kamar', [
                    Kamar::STATUS_TERISI,
                    Kamar::STATUS_KOTOR,
                    Kamar::STATUS_SEDANG_DIBERSIHKAN,
                ]);
            }

            $queryKamar->whereDoesntHave('detailReservasi', function ($detailQuery) use ($tanggal, $hasExpiredCol) {
                $detailQuery->whereHas('reservasi', function ($reservasiQuery) use ($tanggal, $hasExpiredCol) {
                    $reservasiQuery->where('tgl_checkin_rencana', '<=', $tanggal)
                        ->where('tgl_checkout_rencana', '>', $tanggal)
                        ->where(function ($statusQuery) use ($hasExpiredCol) {
                            $statusQuery->whereIn('status_reservasi', ['Confirmed', 'Checked-In'])
                                ->orWhere(function ($pendingQuery) use ($hasExpiredCol) {
                                    $pendingQuery->where('status_reservasi', 'Pending');

                                    if ($hasExpiredCol) {
                                        $pendingQuery->where(function ($expQuery) {
                                            $expQuery->whereNull('expired_at')
                                                ->orWhere('expired_at', '>', now());
                                        });
                                    }
                                });
                        });
                });
            });
        } else {
            $queryKamar = Kamar::with('tipeKamar')
                ->where('status_kamar', Kamar::STATUS_TERSEDIA);
        }

        if ($request->filled('id_tipe')) {
            $queryKamar->where('id_tipe', $request->id_tipe);
        }

        if ($request->filled('kapasitas_tamu')) {
            $kapasitas = $request->kapasitas_tamu;

            $queryKamar->whereHas('tipeKamar', function ($query) use ($kapasitas) {
                $query->where('kapasitas_tamu', '>=', $kapasitas);
            });
        }

        $kamarKosong = $queryKamar->orderBy('nomor_kamar')->get();
        $tipeKamars = TipeKamar::orderBy('nama_tipe')->get();

        return view('welcome', compact('kamarKosong', 'tipeKamars', 'tanggalDipilih'));
    }
}
