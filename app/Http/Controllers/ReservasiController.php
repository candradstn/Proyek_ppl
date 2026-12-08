<?php

namespace App\Http\Controllers;

use App\Models\ChannelReservasi;
use App\Models\DetailReservasi;
use App\Models\Kamar;
use App\Models\MetodePembayaran;
use App\Models\Reservasi;
use App\Models\Tamu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    /**
     * Halaman Form Booking Online mandiri untuk role 'tamu'
     */
    public function bookingIndex(Request $request)
    {
        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        $metodes = MetodePembayaran::where('nama_metode', 'NOT ILIKE', '%tunai%')
            ->orderBy('nama_metode')
            ->get();

        $kamars = Kamar::with('tipeKamar')
            ->orderBy('nomor_kamar')
            ->get()
            ->sortBy(fn ($k) => $k->tipeKamar->harga_per_malam ?? 0)
            ->values();

        $selectedKamarId = $request->query('kamar');

        return view('reservasi.booking', compact('user', 'tamu', 'metodes', 'kamars', 'selectedKamarId'));
    }

    public function storeOnline(Request $request)
    {
        return $this->bookingStore($request);
    }

    /**
     * Simpan Booking Online (DP 30% -> Status Pending)
     */
    public function bookingStore(Request $request)
    {
        $request->validate([
            'nik_ktp'              => 'required|digits:16',
            'nama_lengkap'         => 'required|string|max:100',
            'no_hp'                => 'required|string|max:20',
            'alamat'               => 'nullable|string|max:255',
            'id_metode_bayar_awal' => 'required|integer|exists:metode_pembayaran,id_metode',
            'tgl_checkin_rencana'  => 'required|date|after_or_equal:today',
            'tgl_checkout_rencana' => 'required|date|after:tgl_checkin_rencana',
            'kamar_ids'            => 'required|array|min:1',
            'kamar_ids.*'          => 'integer|exists:kamar,id_kamar',
            'bukti_bayar'          => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pathBukti = null;

        try {
            $kodeBooking = DB::transaction(function () use ($request, &$pathBukti) {
                $tidakTersedia = $this->getKamarTidakTersedia(
                    $request->tgl_checkin_rencana,
                    $request->tgl_checkout_rencana
                );

                $kamars = Kamar::with('tipeKamar')
                    ->whereIn('id_kamar', $request->kamar_ids)
                    ->lockForUpdate()
                    ->get();

                if ($kamars->count() !== count(array_unique($request->kamar_ids))) {
                    throw new \RuntimeException('Salah satu kamar yang dipilih tidak valid.');
                }

                foreach ($kamars as $kamar) {
                    if (isset($tidakTersedia[$kamar->id_kamar])) {
                        throw new \RuntimeException("Kamar {$kamar->nomor_kamar} tidak tersedia ({$tidakTersedia[$kamar->id_kamar]}).");
                    }
                }

                $user = Auth::user();
                $tamu = Tamu::where('nik_ktp', $request->nik_ktp)->first();

                $tamuData = [
                    'nik_ktp'      => $request->nik_ktp,
                    'nama_lengkap' => $request->nama_lengkap,
                    'no_hp'        => $request->no_hp,
                    'alamat'       => $request->alamat,
                ];
                if (Schema::hasColumn('tamu', 'id_user')) {
                    $tamuData['id_user'] = $user->id;
                }

                if ($tamu) {
                    $tamu->update($tamuData);
                } else {
                    $tamu = Tamu::create($tamuData);
                }

                session(['booking_nik_ktp' => $request->nik_ktp]);

                $channelOnline = ChannelReservasi::where('nama_channel', 'ILIKE', '%online%')->first();
                $jumlahMalam = max(1, (int) Carbon::parse($request->tgl_checkin_rencana)
                    ->diffInDays(Carbon::parse($request->tgl_checkout_rencana)));

                $totalHarga = 0;
                foreach ($kamars as $kamar) {
                    $hargaMalam = (int) ($kamar->tipeKamar->harga_per_malam ?? 0);
                    $totalHarga += $hargaMalam * $jumlahMalam;
                }

                $dp = (int) round($totalHarga * 0.30);
                $sisa = $totalHarga - $dp;
                $pathBukti = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

                $reservasi = new Reservasi([
                    'kode_booking'         => $this->generateKodeBooking('ONL'),
                    'id_tamu'              => $tamu->id_tamu,
                    'id_channel'           => $channelOnline->id_channel ?? 1,
                    'id_pegawai'           => null,
                    'tgl_checkin_rencana'  => $request->tgl_checkin_rencana,
                    'tgl_checkout_rencana' => $request->tgl_checkout_rencana,
                    'total_harga_kamar'    => $totalHarga,
                    'nominal_bayar_awal'   => $dp,
                    'sisa_tagihan_kamar'   => $sisa,
                    'id_metode_bayar_awal' => $request->id_metode_bayar_awal,
                    'bukti_bayar'          => $pathBukti,
                    'status_bayar_kamar'   => 'Belum Bayar',
                    'status_reservasi'     => 'Pending',
                ]);
                $reservasi->tgl_pesan = now();
                if (Schema::hasColumn('reservasi', 'jumlah_malam')) {
                    $reservasi->jumlah_malam = $jumlahMalam;
                }
                $reservasi->save();

                $this->simpanDetailReservasi($reservasi->id_reservasi, $kamars, $jumlahMalam);

                return $reservasi->kode_booking;
            });

            return redirect()->route('booking.sukses', $kodeBooking);
        } catch (\Throwable $e) {
            if ($pathBukti && Storage::disk('public')->exists($pathBukti)) {
                Storage::disk('public')->delete($pathBukti);
            }

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Kartu Bukti Pengiriman Reservasi Berhasil untuk role 'tamu'
     */
    public function bookingSukses(string $kodeBooking)
    {
        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        if (!$tamu) {
            abort(404);
        }

        $reservasi = Reservasi::with(['tamu', 'channel', 'metodeBayarAwal', 'detailReservasi.kamar.tipeKamar'])
            ->where('kode_booking', $kodeBooking)
            ->where('id_tamu', $tamu->id_tamu)
            ->firstOrFail();

        return view('reservasi.sukses', compact('reservasi'));
    }

    /**
     * Halaman Khusus Riwayat Reservasi untuk role 'tamu'
     */
    public function riwayatSaya()
    {
        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        $riwayat = collect();
        if ($tamu) {
            $riwayat = Reservasi::with(['channel', 'metodeBayarAwal', 'detailReservasi.kamar.tipeKamar'])
                ->where('id_tamu', $tamu->id_tamu)
                ->orderByDesc('id_reservasi')
                ->get();
        }

        return view('reservasi.riwayat', compact('user', 'tamu', 'riwayat'));
    }

    /**
     * Halaman Kelola Reservasi & Form Walk-In untuk Resepsionis
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $tamus = Tamu::orderBy('nama_lengkap')->get();
        $metodes = MetodePembayaran::orderBy('nama_metode')->get();

        $kamars = Kamar::with('tipeKamar')
            ->orderBy('nomor_kamar')
            ->get()
            ->sortBy(fn ($k) => $k->tipeKamar->harga_per_malam ?? 0)
            ->values();

        $reservasis = Reservasi::with(['tamu', 'channel', 'detailReservasi.kamar'])
            ->when($statusFilter, fn ($q) => $q->where('status_reservasi', $statusFilter))
            ->orderByDesc('id_reservasi')
            ->paginate(10)
            ->withQueryString();

        return view('reservasi.index', compact('tamus', 'metodes', 'kamars', 'reservasis', 'statusFilter'));
    }

    /**
     * Simpan Reservasi Walk-In (Langsung Lunas 100% -> Confirmed)
     */
    public function walkInStore(Request $request)
    {
        $request->validate([
            'id_tamu'              => 'required|integer|exists:tamu,id_tamu',
            'tgl_checkin_rencana'  => 'required|date|after_or_equal:today',
            'tgl_checkout_rencana' => 'required|date|after:tgl_checkin_rencana',
            'id_metode_bayar_awal' => 'required|integer|exists:metode_pembayaran,id_metode',
            'kamar_ids'            => 'required|array|min:1',
            'kamar_ids.*'          => 'integer|exists:kamar,id_kamar',
        ]);

        try {
            $kodeBooking = DB::transaction(function () use ($request) {
                $tidakTersedia = $this->getKamarTidakTersedia(
                    $request->tgl_checkin_rencana,
                    $request->tgl_checkout_rencana
                );

                $kamars = Kamar::with('tipeKamar')
                    ->whereIn('id_kamar', $request->kamar_ids)
                    ->lockForUpdate()
                    ->get();

                if ($kamars->count() !== count(array_unique($request->kamar_ids))) {
                    throw new \RuntimeException('Salah satu kamar yang dipilih tidak valid.');
                }

                foreach ($kamars as $kamar) {
                    if (isset($tidakTersedia[$kamar->id_kamar])) {
                        throw new \RuntimeException("Kamar {$kamar->nomor_kamar} tidak tersedia ({$tidakTersedia[$kamar->id_kamar]}).");
                    }
                }

                $channelWalkIn = ChannelReservasi::where('nama_channel', 'ILIKE', '%walk%')
                    ->orWhere('nama_channel', 'ILIKE', '%tempat%')
                    ->first();

                $jumlahMalam = max(1, (int) Carbon::parse($request->tgl_checkin_rencana)
                    ->diffInDays(Carbon::parse($request->tgl_checkout_rencana)));

                $totalHarga = 0;
                foreach ($kamars as $kamar) {
                    $hargaMalam = (int) ($kamar->tipeKamar->harga_per_malam ?? 0);
                    $totalHarga += $hargaMalam * $jumlahMalam;
                }

                $reservasi = new Reservasi([
                    'kode_booking'         => $this->generateKodeBooking('WLK'),
                    'id_tamu'              => $request->id_tamu,
                    'id_channel'           => $channelWalkIn->id_channel ?? 2,
                    'id_pegawai'           => Auth::id(),
                    'tgl_checkin_rencana'  => $request->tgl_checkin_rencana,
                    'tgl_checkout_rencana' => $request->tgl_checkout_rencana,
                    'total_harga_kamar'    => $totalHarga,
                    'nominal_bayar_awal'   => $totalHarga,
                    'sisa_tagihan_kamar'   => 0,
                    'id_metode_bayar_awal' => $request->id_metode_bayar_awal,
                    'bukti_bayar'          => null,
                    'status_bayar_kamar'   => 'Lunas',
                    'status_reservasi'     => 'Confirmed',
                ]);
                $reservasi->tgl_pesan = now();
                if (Schema::hasColumn('reservasi', 'jumlah_malam')) {
                    $reservasi->jumlah_malam = $jumlahMalam;
                }
                $reservasi->save();

                $this->simpanDetailReservasi($reservasi->id_reservasi, $kamars, $jumlahMalam);

                foreach ($kamars as $kamar) {
                    if ($kamar->status_kamar === 'Tersedia') {
                        $kamar->update(['status_kamar' => 'Dipesan']);
                    }
                }

                return $reservasi->kode_booking;
            });

            return redirect()->route('reservasi.index')
                ->with('success', "Reservasi Walk-in {$kodeBooking} berhasil dibuat (Lunas & Confirmed).");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Verifikasi DP Online oleh Resepsionis (Setujui / Tolak)
     */
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'keputusan' => 'required|in:setujui,tolak',
        ]);

        try {
            $pesan = DB::transaction(function () use ($request, $id) {
                $reservasi = Reservasi::with('detailReservasi')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($reservasi->status_reservasi !== 'Pending') {
                    throw new \RuntimeException("Reservasi {$reservasi->kode_booking} sudah diproses sebelumnya.");
                }

                if ($request->keputusan === 'tolak') {
                    $reservasi->update([
                        'id_pegawai'       => Auth::id(),
                        'status_reservasi' => 'Batal',
                    ]);

                    return "Reservasi {$reservasi->kode_booking} ditolak dan ditandai Batal.";
                }

                $tidakTersedia = $this->getKamarTidakTersedia(
                    $reservasi->tgl_checkin_rencana,
                    $reservasi->tgl_checkout_rencana,
                    $reservasi->id_reservasi
                );

                foreach ($reservasi->detailReservasi as $detail) {
                    $kamar = Kamar::lockForUpdate()->findOrFail($detail->id_kamar);

                    if (isset($tidakTersedia[$kamar->id_kamar])) {
                        throw new \RuntimeException("Gagal setujui: Kamar {$kamar->nomor_kamar} bentrok ({$tidakTersedia[$kamar->id_kamar]}).");
                    }

                    if ($kamar->status_kamar === 'Tersedia') {
                        $kamar->update(['status_kamar' => 'Dipesan']);
                    }
                }

                $reservasi->update([
                    'id_pegawai'         => Auth::id(),
                    'status_bayar_kamar' => 'DP Lunas',
                    'status_reservasi'   => 'Confirmed',
                ]);

                return "Reservasi {$reservasi->kode_booking} berhasil diverifikasi (Confirmed).";
            });

            return redirect()->route('reservasi.index')->with('success', $pesan);
        } catch (\Throwable $e) {
            return redirect()->route('reservasi.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Endpoint JSON untuk pengecekan real-time saat tanggal berubah di form
     */
    public function cekKamarTersedia(Request $request)
    {
        $checkIn  = $request->query('checkin');
        $checkOut = $request->query('checkout');

        if (!$checkIn || !$checkOut || $checkOut <= $checkIn) {
            return response()->json(['tidak_tersedia' => []]);
        }

        return response()->json([
            'tidak_tersedia' => $this->getKamarTidakTersedia($checkIn, $checkOut),
        ]);
    }

    /**
     * Cek daftar id_kamar yang tidak tersedia untuk rentang tanggal tertentu
     */
    private function getKamarTidakTersedia(string $checkIn, string $checkOut, ?int $excludeReservasiId = null): array
    {
        $alasan = [];

        $maintenanceIds = Kamar::where('status_kamar', 'Maintenance')->pluck('id_kamar');
        foreach ($maintenanceIds as $id) {
            $alasan[$id] = 'Sedang Maintenance';
        }

        if ($checkIn <= now()->toDateString()) {
            $sibukHariIni = Kamar::whereIn('status_kamar', ['Terisi', 'Kotor'])
                ->get(['id_kamar', 'status_kamar']);
            foreach ($sibukHariIni as $k) {
                $alasan[$k->id_kamar] = 'Sedang ' . $k->status_kamar . ' hari ini';
            }
        }

        $bentrokIds = DB::table('detail_reservasi')
            ->join('reservasi', 'reservasi.id_reservasi', '=', 'detail_reservasi.id_reservasi')
            ->whereIn('reservasi.status_reservasi', ['Pending', 'Confirmed', 'Checked-In'])
            ->when($excludeReservasiId, fn ($q) => $q->where('reservasi.id_reservasi', '!=', $excludeReservasiId))
            ->where('reservasi.tgl_checkin_rencana', '<', $checkOut)
            ->where('reservasi.tgl_checkout_rencana', '>', $checkIn)
            ->pluck('detail_reservasi.id_kamar')
            ->unique();

        foreach ($bentrokIds as $id) {
            $alasan[$id] = 'Sudah dipesan di tanggal ini';
        }

        return $alasan;
    }

    /**
     * Simpan detail_reservasi menyesuaikan kolom yang ada di database
     */
    private function simpanDetailReservasi(int $idReservasi, $kamars, int $jumlahMalam): void
    {
        $cols = Schema::getColumnListing('detail_reservasi');

        foreach ($kamars as $kamar) {
            $hargaMalam = (int) ($kamar->tipeKamar->harga_per_malam ?? 0);
            $subtotal = $hargaMalam * $jumlahMalam;

            $detail = new DetailReservasi();
            $detail->id_reservasi = $idReservasi;
            $detail->id_kamar = $kamar->id_kamar;

            if (in_array('harga_saat_pesan', $cols, true)) {
                $detail->harga_saat_pesan = $hargaMalam;
            }
            if (in_array('harga_per_malam', $cols, true)) {
                $detail->harga_per_malam = $hargaMalam;
            }
            if (in_array('harga_satuan', $cols, true)) {
                $detail->harga_satuan = $hargaMalam;
            }
            if (in_array('harga_kamar', $cols, true)) {
                $detail->harga_kamar = $hargaMalam;
            }
            if (in_array('harga_kamar_saat_pesan', $cols, true)) {
                $detail->harga_kamar_saat_pesan = $hargaMalam;
            }
            if (in_array('jumlah_malam', $cols, true)) {
                $detail->jumlah_malam = $jumlahMalam;
            }
            if (in_array('subtotal', $cols, true)) {
                $detail->subtotal = $subtotal;
            }

            $detail->save();
        }
    }

    /**
     * Ambil profil Tamu untuk user yang login tanpa bergantung pada kolom id_user
     */
    private function findTamuForUser($user): ?Tamu
    {
        if (!$user) {
            return null;
        }

        if (Schema::hasColumn('tamu', 'id_user')) {
            $tamu = Tamu::where('id_user', $user->id)->first();
            if ($tamu) {
                return $tamu;
            }
        }

        if (session('booking_nik_ktp')) {
            $tamu = Tamu::where('nik_ktp', session('booking_nik_ktp'))->first();
            if ($tamu) {
                return $tamu;
            }
        }

        return Tamu::where('nama_lengkap', $user->name)->first();
    }

    /**
     * Generate kode booking unik: ONL-YYYYMMDD-XXXX / WLK-YYYYMMDD-XXXX
     */
    private function generateKodeBooking(string $prefix): string
    {
        do {
            $kode = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Reservasi::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
