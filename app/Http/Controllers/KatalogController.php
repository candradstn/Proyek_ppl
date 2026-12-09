<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'id_tipe' => 'nullable|integer',
            'kapasitas_tamu' => 'nullable|integer|min:1',
        ]);

        $queryKamar = Kamar::with('tipeKamar')
            ->where('status_kamar', 'Tersedia');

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

        return view('welcome', compact('kamarKosong', 'tipeKamars'));
    }
}
