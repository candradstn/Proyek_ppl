<?php

namespace App\Http\Controllers;

use App\Models\CleaningKamar;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CleaningKamarController extends Controller
{
    public function index()
    {
        // Antrean tugas aktif: Menunggu & Sedang Dikerjakan (diurutkan dari yang paling lama menunggu)
        $antrean = CleaningKamar::with(['kamar.tipeKamar', 'checkOut', 'pegawaiHk'])
            ->whereIn('status_cleaning', [
                CleaningKamar::STATUS_MENUNGGU,
                CleaningKamar::STATUS_SEDANG_DIKERJAKAN,
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        // Riwayat pembersihan yang sudah selesai
        $riwayat = CleaningKamar::with(['kamar.tipeKamar', 'pegawaiHk'])
            ->where('status_cleaning', CleaningKamar::STATUS_SELESAI)
            ->orderBy('waktu_selesai', 'desc')
            ->paginate(10);

        // Ringkasan statistik untuk kartu atas
        $jumlahMenunggu = $antrean->where('status_cleaning', CleaningKamar::STATUS_MENUNGGU)->count();
        $jumlahDikerjakan = $antrean->where('status_cleaning', CleaningKamar::STATUS_SEDANG_DIKERJAKAN)->count();
        $jumlahSelesaiHariIni = CleaningKamar::where('status_cleaning', CleaningKamar::STATUS_SELESAI)
            ->whereDate('waktu_selesai', today())
            ->count();

        return view('cleaning-kamar.index', compact(
            'antrean',
            'riwayat',
            'jumlahMenunggu',
            'jumlahDikerjakan',
            'jumlahSelesaiHariIni'
        ));
    }

    public function mulai($id)
    {
        $cleaning = CleaningKamar::with('kamar')->findOrFail($id);

        if ($cleaning->status_cleaning !== CleaningKamar::STATUS_MENUNGGU) {
            return redirect()->route('cleaning-kamar.index')
                ->with('error', 'Tugas pembersihan ini sudah dikerjakan atau telah selesai.');
        }

        DB::transaction(function () use ($cleaning) {
            $cleaning->update([
                'id_pegawai_hk'   => Auth::id(),
                'waktu_mulai'     => now(),
                'status_cleaning' => CleaningKamar::STATUS_SEDANG_DIKERJAKAN,
            ]);

            $cleaning->kamar->update([
                'status_kamar' => Kamar::STATUS_SEDANG_DIBERSIHKAN,
            ]);
        });

        return redirect()->route('cleaning-kamar.index')
            ->with('success', "Pembersihan kamar {$cleaning->kamar->nomor_kamar} dimulai.");
    }

    public function selesai(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan_kondisi_kamar' => 'nullable|string|max:1000',
        ], [
            'catatan_kondisi_kamar.max' => 'Catatan kondisi kamar maksimal 1000 karakter.',
        ]);

        $cleaning = CleaningKamar::with('kamar')->findOrFail($id);

        if ($cleaning->status_cleaning !== CleaningKamar::STATUS_SEDANG_DIKERJAKAN) {
            return redirect()->route('cleaning-kamar.index')
                ->with('error', 'Status pembersihan harus "Sedang Dikerjakan" sebelum diselesaikan.');
        }

        DB::transaction(function () use ($cleaning, $validated) {
            $cleaning->update([
                'id_pegawai_hk'         => $cleaning->id_pegawai_hk ?? Auth::id(),
                'waktu_selesai'         => now(),
                'status_cleaning'       => CleaningKamar::STATUS_SELESAI,
                'catatan_kondisi_kamar' => $validated['catatan_kondisi_kamar'] ?? null,
            ]);

            $cleaning->kamar->update([
                'status_kamar' => Kamar::STATUS_TERSEDIA,
            ]);
        });

        return redirect()->route('cleaning-kamar.index')
            ->with('success', "Kamar {$cleaning->kamar->nomor_kamar} selesai dibersihkan dan kini Tersedia.");
    }
}
