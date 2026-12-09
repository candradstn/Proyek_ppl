<?php

namespace App\Http\Controllers;

use App\Models\CheckOut;
use App\Models\CleaningKamar;
use App\Models\Folio;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckOutController extends Controller
{
    public function show($id)
    {
        $folio = Folio::with([
            'checkIn.reservasi.tamu',
            'checkIn.reservasi.detailReservasi.kamar',
            'details.jenisDenda',
        ])->findOrFail($id);

        if ($folio->status_folio != 'Aktif') {
            return redirect()
                ->route('folio.index')
                ->with('error', 'Folio ini sudah tidak aktif.');
        }

        $reservasi = $folio->checkIn->reservasi;
        $totalKeseluruhan =
            $folio->total_biaya_kamar + $folio->total_biaya_denda;
        $sisaTagihan = $folio->sisa_tagihan;
        $metodePembayaran = MetodePembayaran::orderBy('nama_metode')->get();

        return view('checkout.show', compact(
            'folio',
            'reservasi',
            'totalKeseluruhan',
            'sisaTagihan',
            'metodePembayaran'
        ));
    }

    public function store(Request $request, $id)
    {
        $folio = Folio::findOrFail($id);

        if ($folio->status_folio != 'Aktif') {
            return redirect()
                ->route('folio.index')
                ->with('error', 'Folio ini sudah pernah diproses.');
        }

        if ($folio->sisa_tagihan > 0) {
            $data = $request->validate([
                'id_metode_bayar_akhir' =>
                    'required|exists:metode_pembayaran,id_metode',
                'catatan_checkout' => 'nullable|string|max:1000',
            ]);
        } else {
            $data = $request->validate([
                'id_metode_bayar_akhir' =>
                    'nullable|exists:metode_pembayaran,id_metode',
                'catatan_checkout' => 'nullable|string|max:1000',
            ]);
        }

        $checkIn = $folio->checkIn;
        $reservasi = $checkIn->reservasi;
        $detailsKamar = $reservasi->detailReservasi()->with('kamar')->get();

        $totalKeseluruhan =
            $folio->total_biaya_kamar + $folio->total_biaya_denda;
        $sisaTagihan = $folio->sisa_tagihan;

        DB::transaction(function () use (
            $folio,
            $checkIn,
            $reservasi,
            $detailsKamar,
            $data,
            $totalKeseluruhan,
            $sisaTagihan
        ) {
            $checkout = CheckOut::create([
                'id_checkin' => $checkIn->id_checkin,
                'id_folio' => $folio->id_folio,
                'id_pegawai' => Auth::id(),
                'id_metode_bayar_akhir' =>
                    $data['id_metode_bayar_akhir'] ?? null,
                'waktu_checkout_aktual' => now(),
                'total_biaya_kamar' => $folio->total_biaya_kamar,
                'total_denda_folio' => $folio->total_biaya_denda,
                'total_keseluruhan' => $totalKeseluruhan,
                'nominal_bayar_akhir' => $sisaTagihan,
                'jaminan_dikembalikan' => true,
                'catatan_checkout' => $data['catatan_checkout'] ?? null,
            ]);

            $folio->update([
                'total_sudah_dibayar' =>
                    $folio->total_sudah_dibayar + $sisaTagihan,
                'sisa_tagihan' => 0,
                'status_folio' => 'Lunas',
            ]);

            $checkIn->update([
                'status_jaminan' => 'Dikembalikan',
            ]);

            $reservasi->update([
                'status_reservasi' => 'Selesai',
            ]);

            foreach ($detailsKamar as $detail) {
                $kamar = $detail->kamar;

                $kamar->update([
                    'status_kamar' => 'Kotor',
                ]);

                CleaningKamar::create([
                    'id_kamar' => $kamar->id_kamar,
                    'id_checkout' => $checkout->id_checkout,
                    'id_pegawai_hk' => null,
                    'status_cleaning' => 'Menunggu',
                ]);
            }
        });

        return redirect()
            ->route('folio.index')
            ->with('success', 'Check-Out selesai. Kamar masuk antrean Cleaning.');
    }
}
