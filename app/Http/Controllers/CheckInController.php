<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckInRequest;
use App\Models\CheckIn;
use App\Models\Folio;
use App\Models\Kamar;
use App\Models\MetodePembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckInController extends Controller
{
    private const STATUS_KAMAR_TIDAK_SIAP = [
        Kamar::STATUS_TERISI,
        Kamar::STATUS_KOTOR,
        Kamar::STATUS_SEDANG_DIBERSIHKAN,
    ];

    /**
     * Daftar reservasi Confirmed (siap Check-In) & riwayat Check-In
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $siapCheckIn = Reservasi::with(['tamu', 'channel', 'detailReservasi.kamar.tipeKamar'])
            ->where('status_reservasi', 'Confirmed')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_booking', 'ILIKE', "%{$search}%")
                      ->orWhereHas('tamu', function ($qt) use ($search) {
                          $qt->where('nama_lengkap', 'ILIKE', "%{$search}%")
                             ->orWhere('nik_ktp', 'ILIKE', "%{$search}%");
                      });
                });
            })
            ->orderBy('tgl_checkin_rencana')
            ->get();

        $riwayatCheckIn = CheckIn::with([
                'reservasi.tamu',
                'reservasi.channel',
                'reservasi.detailReservasi.kamar',
                'pegawai',
                'metodePelunasan',
            ])
            ->orderByDesc('id_checkin')
            ->paginate(10)
            ->withQueryString();

        return view('check-in.index', compact('siapCheckIn', 'riwayatCheckIn', 'search'));
    }

    /**
     * Form proses Check-In untuk satu reservasi berstatus Confirmed
     */
    public function create($id)
    {
        $reservasi = Reservasi::with(['tamu', 'channel', 'metodeBayarAwal', 'detailReservasi.kamar.tipeKamar'])
            ->findOrFail($id);

        if ($reservasi->status_reservasi !== 'Confirmed') {
            return redirect()->route('check-in.index')
                ->with('error', "Reservasi {$reservasi->kode_booking} tidak dapat di-check-in karena berstatus {$reservasi->status_reservasi}.");
        }

        foreach ($reservasi->detailReservasi as $detail) {
            $kamar = $detail->kamar;

            if ($kamar && $this->cekKamarBelumSiap($kamar)) {
                return redirect()->route('check-in.index')
                    ->with('error', $this->pesanKamarBelumSiap($reservasi, $kamar));
            }
        }

        $metodes = MetodePembayaran::orderBy('nama_metode')->get();

        return view('check-in.create', compact('reservasi', 'metodes'));
    }

    /**
     * Eksekusi Check-In secara atomik:
     * 1. Catat pelunasan sisa kamar (jika ada) & jaminan KTP di tabel check_in
     * 2. Update reservasi -> Checked-In, Lunas, sisa 0
     * 3. Update seluruh kamar pada detail_reservasi -> Terisi
     * 4. Buka header folio aktif (serah terima ke Anggota 2)
     */
    public function store(StoreCheckInRequest $request, $id)
    {
        try {
            $kodeBooking = DB::transaction(function () use ($request, $id) {
                $reservasi = Reservasi::with('detailReservasi.kamar')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($reservasi->status_reservasi !== 'Confirmed') {
                    throw new \RuntimeException('Reservasi ini bukan berstatus Confirmed atau sudah pernah Check-In.');
                }

                if (CheckIn::where('id_reservasi', $reservasi->id_reservasi)->exists()) {
                    throw new \RuntimeException('Data Check-In untuk reservasi ini sudah tercatat.');
                }

                $kamars = [];
                foreach ($reservasi->detailReservasi as $detail) {
                    $kamar = Kamar::lockForUpdate()->findOrFail($detail->id_kamar);

                    if ($this->cekKamarBelumSiap($kamar)) {
                        throw new \RuntimeException($this->pesanKamarBelumSiap($reservasi, $kamar));
                    }

                    $kamars[] = $kamar;
                }

                $sisaTagihan = (int) $reservasi->sisa_tagihan_kamar;
                $nominalPelunasan = $sisaTagihan > 0 ? $sisaTagihan : 0;
                $idMetodePelunasan = $sisaTagihan > 0 ? $request->id_metode_pelunasan : null;

                // 1. Insert header check_in
                $checkIn = CheckIn::create([
                    'id_reservasi'            => $reservasi->id_reservasi,
                    'id_pegawai'              => Auth::id(),
                    'waktu_checkin_aktual'    => now(),
                    'nominal_pelunasan_kamar' => $nominalPelunasan,
                    'id_metode_pelunasan'     => $idMetodePelunasan,
                    'jenis_dokumen_jaminan'   => $request->jenis_dokumen_jaminan,
                    'nomor_dokumen_jaminan'   => $request->nomor_dokumen_jaminan,
                    'status_jaminan'          => 'Ditahan',
                ]);

                // 2. Update reservasi -> Checked-In & Lunas
                $reservasi->update([
                    'sisa_tagihan_kamar' => 0,
                    'status_bayar_kamar' => 'Lunas',
                    'status_reservasi'   => 'Checked-In',
                ]);

                // 3. Update seluruh kamar pada reservasi -> Terisi
                foreach ($kamars as $kamar) {
                    $kamar->update(['status_kamar' => Kamar::STATUS_TERISI]);
                }

                // 4. Otomatis buka header folio aktif (serah terima ke Anggota 2)
                Folio::create([
                    'id_checkin'          => $checkIn->id_checkin,
                    'total_biaya_kamar'   => (int) $reservasi->total_harga_kamar,
                    'total_biaya_denda'   => 0,
                    'total_sudah_dibayar' => (int) $reservasi->total_harga_kamar,
                    'sisa_tagihan'        => 0,
                    'status_folio'        => 'Aktif',
                ]);

                return $reservasi->kode_booking;
            });

            return redirect()->route('check-in.index')
                ->with('success', "Check-In reservasi {$kodeBooking} berhasil. Status kamar kini Terisi dan Folio aktif telah dibuka.");
        } catch (\RuntimeException $e) {
            return redirect()->route('check-in.index')->with('error', $e->getMessage());
        }
    }

    private function cekKamarBelumSiap(Kamar $kamar): bool
    {
        return in_array($kamar->status_kamar, self::STATUS_KAMAR_TIDAK_SIAP, true);
    }

    private function pesanKamarBelumSiap(Reservasi $reservasi, Kamar $kamar): string
    {
        return "Reservasi {$reservasi->kode_booking} belum dapat di-check-in karena Kamar {$kamar->nomor_kamar} masih berstatus {$kamar->status_kamar}.";
    }
}
