<?php

namespace App\Http\Controllers;

use App\Models\DetailFolio;
use App\Models\Folio;
use App\Models\JenisDenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FolioController extends Controller
{
    public function inspection()
    {
        $folios = Folio::with([
            'checkIn.reservasi.tamu',
            'checkIn.reservasi.detailReservasi.kamar',
        ])
            ->where('status_folio', 'Aktif')
            ->orderByDesc('id_folio')
            ->get();

        return view('cleaning-kamar.inspection', compact('folios'));
    }

    public function index()
    {
        $folios = Folio::with([
            'checkIn.reservasi.tamu',
            'checkIn.reservasi.detailReservasi.kamar',
        ])
            ->where('status_folio', 'Aktif')
            ->orderByDesc('id_folio')
            ->get();

        return view('folio.index', compact('folios'));
    }

    public function show($id)
    {
        $folio = Folio::with([
            'checkIn.reservasi.tamu',
            'checkIn.reservasi.detailReservasi.kamar',
            'details.jenisDenda',
            'details.pegawai',
        ])->findOrFail($id);

        if ($folio->status_folio != 'Aktif') {
            return back()->with('error', 'Folio ini sudah tidak aktif.');
        }

        $reservasi = $folio->checkIn->reservasi;
        $jenisDendas = JenisDenda::orderBy('nama_item')->get();

        return view('folio.show', compact(
            'folio',
            'reservasi',
            'jenisDendas'
        ));
    }

    public function storeDetail(Request $request, $id)
    {
        $folio = Folio::findOrFail($id);

        if ($folio->status_folio != 'Aktif') {
            return back()->with('error', 'Denda hanya dapat ditambahkan ke Folio aktif.');
        }

        $data = $request->validate([
            'id_jenis_denda' => 'required|exists:jenis_denda,id_jenis_denda',
            'waktu_kejadian' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'catatan_kejadian' => 'nullable|string|max:1000',
        ]);

        $jenisDenda = JenisDenda::findOrFail($data['id_jenis_denda']);
        $subtotal = $jenisDenda->nominal_denda * $data['jumlah'];

        DB::transaction(function () use ($folio, $jenisDenda, $data, $subtotal) {
            DetailFolio::create([
                'id_folio' => $folio->id_folio,
                'id_jenis_denda' => $jenisDenda->id_jenis_denda,
                'id_pegawai' => Auth::id(),
                'waktu_kejadian' => $data['waktu_kejadian'],
                'jumlah' => $data['jumlah'],
                'nominal_satuan' => $jenisDenda->nominal_denda,
                'subtotal' => $subtotal,
                'catatan_kejadian' => $data['catatan_kejadian'] ?? null,
            ]);

            $folio->total_biaya_denda =
                $folio->total_biaya_denda + $subtotal;

            $folio->sisa_tagihan =
                $folio->sisa_tagihan + $subtotal;

            $folio->save();
        });

        return redirect()
            ->route('folio.show', $folio->id_folio)
            ->with('success', 'Temuan berhasil ditambahkan ke Folio.');
    }
}
