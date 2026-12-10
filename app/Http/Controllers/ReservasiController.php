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
        $this->syncExpiredReservations();

        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        $metodes = MetodePembayaran::where('nama_metode', 'NOT ILIKE', '%tunai%')
            ->orderBy('nama_metode')
            ->get();

        $kamars = Kamar::with('tipeKamar')
            ->orderBy('nomor_kamar')
            ->get()
            ->sortBy(function ($k) {
                return $k->tipeKamar->harga_per_malam ?? 0;
            })
            ->values();

        $selectedKamarId = $request->query('kamar');
        $persenDp = $this->ambilPersenDpOnline();
        $persenSisa = max(0, 100 - $persenDp);

        return view('reservasi.booking', compact('user', 'tamu', 'metodes', 'kamars', 'selectedKamarId', 'persenDp', 'persenSisa'));
    }

    /**
     * Tahap 1: Simpan pesanan sebagai Pending dengan batas waktu 15 menit (kunci kamar)
     */
    public function bookingStore(Request $request)
    {
        $user = Auth::user();
        $tamuUser = Tamu::where('user_id', $user->id)->first();

        $aturanNik = 'required|digits:16|unique:tamu,nik_ktp';
        if ($tamuUser) {
            $aturanNik = 'required|digits:16|unique:tamu,nik_ktp,' . $tamuUser->id_tamu . ',id_tamu';
        }

        $request->validate([
            'nik_ktp'              => $aturanNik,
            'nama_lengkap'         => 'required|string|max:100',
            'no_hp'                => 'required|string|max:20',
            'alamat'               => 'nullable|string|max:255',
            'tgl_checkin_rencana'  => 'required|date|after_or_equal:today',
            'tgl_checkout_rencana' => 'required|date|after:tgl_checkin_rencana',
            'kamar_ids'            => 'required|array|min:1',
            'kamar_ids.*'          => 'integer|exists:kamar,id_kamar',
        ], [
            'nik_ktp.unique' => 'NIK KTP sudah terdaftar pada pelanggan lain. Gunakan NIK KTP Anda sendiri.',
            'nik_ktp.digits' => 'NIK KTP harus tepat 16 digit angka.',
        ]);

        try {
            $kodeBooking = DB::transaction(function () use ($request, $user) {
                $this->syncExpiredReservations();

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

                $tamu = Tamu::where('user_id', $user->id)->first();

                $tamuData = [
                    'user_id'      => $user->id,
                    'nik_ktp'      => $request->nik_ktp,
                    'nama_lengkap' => $request->nama_lengkap,
                    'no_hp'        => $request->no_hp,
                    'email'        => $user->email,
                    'alamat'       => $request->alamat,
                ];

                if ($tamu) {
                    $tamu->update($tamuData);
                } else {
                    $tamu = Tamu::create($tamuData);
                }

                $channelOnline = ChannelReservasi::where('nama_channel', 'ILIKE', '%online%')->first();
                $jumlahMalam = max(1, (int) Carbon::parse($request->tgl_checkin_rencana)
                    ->diffInDays(Carbon::parse($request->tgl_checkout_rencana)));

                $totalHarga = 0;
                foreach ($kamars as $kamar) {
                    $hargaMalam = (int) ($kamar->tipeKamar->harga_per_malam ?? 0);
                    $totalHarga += $hargaMalam * $jumlahMalam;
                }

                $persenDp = $this->ambilPersenDpOnline($channelOnline);
                $dp   = (int) round($totalHarga * ($persenDp / 100));
                $sisa = max(0, $totalHarga - $dp);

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
                    'id_metode_bayar_awal' => null,
                    'bukti_bayar'          => null,
                    'status_bayar_kamar'   => 'Belum Bayar',
                    'status_reservasi'     => 'Pending',
                ]);
                $reservasi->tgl_pesan = now();
                if (Schema::hasColumn('reservasi', 'expired_at')) {
                    $reservasi->expired_at = now()->addMinutes(15);
                }
                if (Schema::hasColumn('reservasi', 'jumlah_malam')) {
                    $reservasi->jumlah_malam = $jumlahMalam;
                }
                $reservasi->save();

                $this->simpanDetailReservasi($reservasi->id_reservasi, $kamars, $jumlahMalam);

                return $reservasi->kode_booking;
            });

            return redirect()->route('booking.bayar', $kodeBooking)
                ->with('success', 'Kamar berhasil dikunci sementara. Selesaikan pembayaran DP sebelum waktu habis.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Tahap 2 (Form): Halaman Pembayaran DP dengan hitung mundur batas waktu
     */
    public function bookingBayar(string $kodeBooking)
    {
        $this->syncExpiredReservations();

        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        if (! $tamu) {
            abort(404);
        }

        $reservasi = Reservasi::with(['tamu', 'channel', 'detailReservasi.kamar.tipeKamar'])
            ->where('kode_booking', $kodeBooking)
            ->where('id_tamu', $tamu->id_tamu)
            ->firstOrFail();

        if ($reservasi->status_reservasi === 'Expired' || $reservasi->status_reservasi === 'Batal') {
            return redirect()->route('booking.index')
                ->with('error', 'Batas waktu pembayaran untuk kode ' . $kodeBooking . ' telah habis. Silakan pesan kembali.');
        }

        if (in_array($reservasi->status_reservasi, ['Confirmed', 'Checked-In', 'Selesai'], true)) {
            return redirect()->route('booking.sukses', $reservasi->kode_booking);
        }

        $metodes = MetodePembayaran::where('nama_metode', 'NOT ILIKE', '%tunai%')
            ->orderBy('nama_metode')
            ->get();

        return view('reservasi.bayar', compact('reservasi', 'metodes'));
    }

    /**
     * Tahap 2 (Proses): Bayar DP -> Otomatis Confirmed (tanpa konfirmasi resepsionis)
     */
    public function bookingBayarStore(Request $request, string $kodeBooking)
    {
        $request->validate([
            'id_metode_bayar_awal' => 'required|integer|exists:metode_pembayaran,id_metode',
            'bukti_bayar'          => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        if (! $tamu) {
            abort(404);
        }

        $pathBukti = null;

        try {
            DB::transaction(function () use ($request, $kodeBooking, $tamu, &$pathBukti) {
                $reservasi = Reservasi::with('detailReservasi')
                    ->where('kode_booking', $kodeBooking)
                    ->where('id_tamu', $tamu->id_tamu)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($reservasi->status_reservasi !== 'Pending') {
                    throw new \RuntimeException('Status reservasi sudah tidak dapat dibayar.');
                }

                if ($reservasi->expired_at && now()->greaterThanOrEqualTo($reservasi->expired_at)) {
                    $reservasi->status_reservasi = 'Expired';
                    $reservasi->save();
                    throw new \RuntimeException('Waktu pembayaran sudah habis, kamar telah dilepas kembali.');
                }

                $pathBukti = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

                $reservasi->id_metode_bayar_awal = $request->id_metode_bayar_awal;
                $reservasi->bukti_bayar          = $pathBukti;
                $reservasi->status_bayar_kamar   = ((int) $reservasi->sisa_tagihan_kamar <= 0) ? 'Lunas' : 'DP Lunas';
                $reservasi->status_reservasi     = 'Confirmed';
                if (Schema::hasColumn('reservasi', 'expired_at')) {
                    $reservasi->expired_at = null;
                }
                $reservasi->save();

                foreach ($reservasi->detailReservasi as $detail) {
                    $kamar = Kamar::lockForUpdate()->find($detail->id_kamar);
                    if ($kamar && $kamar->status_kamar === 'Tersedia') {
                        $kamar->update(['status_kamar' => 'Dipesan']);
                    }
                }
            });

            return redirect()->route('booking.sukses', $kodeBooking)
                ->with('success', 'Pembayaran DP berhasil! Reservasi langsung terkonfirmasi dan siap untuk Check-In.');
        } catch (\Throwable $e) {
            if ($pathBukti && Storage::disk('public')->exists($pathBukti)) {
                Storage::disk('public')->delete($pathBukti);
            }

            return redirect()->route('booking.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Kartu Bukti Reservasi Terkonfirmasi untuk role 'tamu'
     */
    public function bookingSukses(string $kodeBooking)
    {
        $user = Auth::user();
        $tamu = $this->findTamuForUser($user);

        if (! $tamu) {
            abort(404);
        }

        $reservasi = Reservasi::with(['tamu', 'channel', 'metodeBayarAwal', 'detailReservasi.kamar.tipeKamar'])
            ->where('kode_booking', $kodeBooking)
            ->where('id_tamu', $tamu->id_tamu)
            ->firstOrFail();

        if ($reservasi->status_reservasi === 'Pending') {
            return redirect()->route('booking.bayar', $reservasi->kode_booking);
        }

        return view('reservasi.sukses', compact('reservasi'));
    }

    /**
     * Halaman Khusus Riwayat Reservasi untuk role 'tamu'
     */
    public function riwayatSaya()
    {
        $this->syncExpiredReservations();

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
        $this->syncExpiredReservations();

        $statusFilter = $request->query('status');

        $tamus = Tamu::orderBy('nama_lengkap')->get();
        $metodes = MetodePembayaran::orderBy('nama_metode')->get();

        $kamars = Kamar::with('tipeKamar')
            ->orderBy('nomor_kamar')
            ->get()
            ->sortBy(function ($k) {
                return $k->tipeKamar->harga_per_malam ?? 0;
            })
            ->values();

        $reservasis = Reservasi::with(['tamu', 'channel', 'detailReservasi.kamar'])
            ->when($statusFilter, function ($q) use ($statusFilter) {
                return $q->where('status_reservasi', $statusFilter);
            })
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
                $this->syncExpiredReservations();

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
     * Endpoint JSON untuk pengecekan real-time saat tanggal berubah di form
     */
    public function cekKamarTersedia(Request $request)
    {
        $this->syncExpiredReservations();

        $checkIn = $request->query('checkin');
        $checkOut = $request->query('checkout');

        if (! $checkIn || ! $checkOut || $checkOut <= $checkIn) {
            return response()->json(['tidak_tersedia' => []]);
        }

        return response()->json([
            'tidak_tersedia' => $this->getKamarTidakTersedia($checkIn, $checkOut),
        ]);
    }

    /**
     * Ubah otomatis status Pending yang melewati expired_at menjadi Expired
     */
    private function syncExpiredReservations(): void
    {
        if (! Schema::hasColumn('reservasi', 'expired_at')) {
            return;
        }

        Reservasi::where('status_reservasi', 'Pending')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->update(['status_reservasi' => 'Expired']);
    }

    /**
     * Cek daftar id_kamar yang tidak tersedia (termasuk Pending yang belum expired)
     */
    private function getKamarTidakTersedia(string $checkIn, string $checkOut, ?int $excludeReservasiId = null): array
    {
        $alasan = [];

        if ($checkIn <= now()->toDateString()) {
            $sibukHariIni = Kamar::whereIn('status_kamar', [
                Kamar::STATUS_TERISI,
                Kamar::STATUS_KOTOR,
                Kamar::STATUS_SEDANG_DIBERSIHKAN,
            ])->get(['id_kamar', 'status_kamar']);
            foreach ($sibukHariIni as $k) {
                $alasan[$k->id_kamar] = 'Sedang ' . $k->status_kamar . ' hari ini';
            }
        }

        $hasExpiredCol = Schema::hasColumn('reservasi', 'expired_at');

        $bentrokRows = DB::table('detail_reservasi')
            ->join('reservasi', 'reservasi.id_reservasi', '=', 'detail_reservasi.id_reservasi')
            ->where(function ($q) use ($hasExpiredCol) {
                $q->whereIn('reservasi.status_reservasi', ['Confirmed', 'Checked-In'])
                    ->orWhere(function ($pendingQ) use ($hasExpiredCol) {
                        $pendingQ->where('reservasi.status_reservasi', 'Pending');
                        if ($hasExpiredCol) {
                            $pendingQ->where(function ($expQ) {
                                $expQ->whereNull('reservasi.expired_at')
                                    ->orWhere('reservasi.expired_at', '>', now());
                            });
                        }
                    });
            })
            ->when($excludeReservasiId, function ($q) use ($excludeReservasiId) {
                return $q->where('reservasi.id_reservasi', '!=', $excludeReservasiId);
            })
            ->where('reservasi.tgl_checkin_rencana', '<', $checkOut)
            ->where('reservasi.tgl_checkout_rencana', '>', $checkIn)
            ->get(['detail_reservasi.id_kamar', 'reservasi.status_reservasi']);

        foreach ($bentrokRows as $row) {
            $alasan[$row->id_kamar] = $row->status_reservasi === 'Pending'
                ? 'Sedang dipesan tamu lain (menunggu pembayaran)'
                : 'Sudah dipesan di tanggal ini';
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

            $detail = new DetailReservasi;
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
     * Ambil profil Tamu untuk user yang login berdasarkan user_id
     */
    private function findTamuForUser($user): ?Tamu
    {
        if (! $user) {
            return null;
        }

        return Tamu::where('user_id', $user->id)->first();
    }

    /**
     * Ambil persentase DP channel online dari Master Channel Reservasi
     */
    private function ambilPersenDpOnline(?ChannelReservasi $channelOnline = null): int
    {
        if (! $channelOnline) {
            $channelOnline = ChannelReservasi::where('nama_channel', 'ILIKE', '%online%')->first();
        }

        $persen = (int) ($channelOnline->persen_bayar_awal ?? 30);

        if ($persen < 1 || $persen > 100) {
            return 30;
        }

        return $persen;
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
