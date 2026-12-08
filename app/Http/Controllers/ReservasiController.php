<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservasiOnlineRequest;
use App\Http\Requests\StoreReservasiWalkInRequest;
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
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    /**
     * Halaman Form Booking Online mandiri untuk role 'tamu'
     */
    public function bookingIndex(Request $request)
    {
        $user = Auth::user();
        $tamu = Tamu::where('user_id', $user->id)->first();

        $kamars = Kamar::with('tipeKamar')
            ->where('status_kamar', 'Tersedia')
            ->orderBy('nomor_kamar')
            ->get();

        $metodes = MetodePembayaran::where('nama_metode', 'NOT ILIKE', '%tunai%')
            ->orderBy('nama_metode')
            ->get();

        $selectedKamarId = $request->query('kamar');

        return view(
            'reservasi.booking',
            compact('user', 'tamu', 'kamars', 'metodes', 'selectedKamarId')
        );
    }

    /**
     * Simpan Reservasi Online (DP 30%, status Pending, kamar tetap Tersedia)
     */
    public function storeOnline(StoreReservasiOnlineRequest $request)
    {
        $channel = ChannelReservasi::where('nama_channel', 'Online Website')->first();
        if (!$channel) {
            return back()->withInput()->with('error', 'Channel reservasi "Online Website" belum tersedia di master.');
        }

        $user = Auth::user();
        $malam = max(1, Carbon::parse($request->tgl_checkin_rencana)->diffInDays(Carbon::parse($request->tgl_checkout_rencana)));

        try {
            $reservasi = DB::transaction(function () use ($request, $channel, $user, $malam) {
                $tamu = Tamu::where('user_id', $user->id)->first()
                    ?? Tamu::where('nik_ktp', $request->nik_ktp)->first();

                if ($tamu) {
                    $tamu->update([
                        'user_id'      => $user->id,
                        'nik_ktp'      => $request->nik_ktp,
                        'nama_lengkap' => $request->nama_lengkap,
                        'no_hp'        => $request->no_hp,
                        'email'        => $tamu->email ?? $user->email,
                        'alamat'       => $request->alamat,
                    ]);
                } else {
                    $tamu = Tamu::create([
                        'user_id'      => $user->id,
                        'nik_ktp'      => $request->nik_ktp,
                        'nama_lengkap' => $request->nama_lengkap,
                        'no_hp'        => $request->no_hp,
                        'email'        => $user->email,
                        'alamat'       => $request->alamat,
                    ]);
                }

                $kamars = Kamar::with('tipeKamar')
                    ->whereIn('id_kamar', $request->kamar_ids)
                    ->lockForUpdate()
                    ->get();

                if ($kamars->count() !== count($request->kamar_ids)) {
                    throw new \RuntimeException('Salah satu kamar yang dipilih tidak ditemukan.');
                }

                foreach ($kamars as $kamar) {
                    if ($kamar->status_kamar !== 'Tersedia') {
                        throw new \RuntimeException("Kamar {$kamar->nomor_kamar} sudah tidak tersedia.");
                    }
                }

                $totalHargaKamar = 0;
                $itemsDetail = [];
                foreach ($kamars as $kamar) {
                    $hargaMalam = (int) ($kamar->tipeKamar->harga_per_malam ?? 0);
                    $subtotal = $hargaMalam * $malam;
                    $totalHargaKamar += $subtotal;

                    $itemsDetail[] = [
                        'id_kamar'         => $kamar->id_kamar,
                        'harga_saat_pesan' => $hargaMalam,
                        'subtotal'         => $subtotal,
                    ];
                }

                $persenDp = (int) ($channel->persen_bayar_awal ?? 30);
                $nominalDp = (int) round($totalHargaKamar * ($persenDp / 100));
                $sisaTagihan = max(0, $totalHargaKamar - $nominalDp);

                $buktiPath = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

                $reservasi = Reservasi::create([
                    'kode_booking'         => $this->generateKodeBooking('ONL'),
                    'id_tamu'              => $tamu->id_tamu,
                    'id_channel'           => $channel->id_channel,
                    'id_pegawai'           => null,
                    'id_metode_bayar_awal' => $request->id_metode_bayar_awal,
                    'tgl_pesan'            => now(),
                    'tgl_checkin_rencana'  => $request->tgl_checkin_rencana,
                    'tgl_checkout_rencana' => $request->tgl_checkout_rencana,
                    'total_harga_kamar'    => $totalHargaKamar,
                    'nominal_bayar_awal'   => $nominalDp,
                    'sisa_tagihan_kamar'   => $sisaTagihan,
                    'bukti_bayar'          => $buktiPath,
                    'status_bayar_kamar'   => 'Belum Bayar',
                    'status_reservasi'     => 'Pending',
                ]);

                foreach ($itemsDetail as $detail) {
                    DetailReservasi::create([
                        'id_reservasi'     => $reservasi->id_reservasi,
                        'id_kamar'         => $detail['id_kamar'],
                        'harga_saat_pesan' => $detail['harga_saat_pesan'],
                        'subtotal'         => $detail['subtotal'],
                    ]);
                }

                return $reservasi;
            });

            return redirect()->route('booking.sukses', $reservasi->kode_booking);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Kartu Bukti Pengiriman Reservasi Berhasil
     */
    public function bookingSukses(string $kodeBooking)
    {
        $user = Auth::user();
        $tamu = Tamu::where('user_id', $user->id)->firstOrFail();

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
        $tamu = Tamu::where('user_id', $user->id)->first();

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
     * Halaman daftar & form Reservasi Di Tempat (Walk-in) untuk role 'resepsionis'
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $reservasis = Reservasi::with(['tamu', 'channel', 'pegawai', 'metodeBayarAwal', 'detailReservasi.kamar.tipeKamar'])
            ->when($statusFilter, fn ($q) => $q->where('status_reservasi', $statusFilter))
            ->orderByDesc('id_reservasi')
            ->paginate(10)
            ->withQueryString();

        $tamus = Tamu::orderBy('nama_lengkap')->get();
        $kamars = Kamar::with('tipeKamar')
            ->where('status_kamar', 'Tersedia')
            ->orderBy('nomor_kamar')
            ->get();
        $metodes = MetodePembayaran::orderBy('nama_metode')->get();

        return view('reservasi.index', compact('reservasis', 'tamus', 'kamars', 'metodes', 'statusFilter'));
    }

    /**
     * Simpan Reservasi Di Tempat / Walk-in (Langsung Lunas 100%, Confirmed, kamar -> Dipesan)
     */
    public function storeWalkIn(StoreReservasiWalkInRequest $request)
    {
        $channel = ChannelReservasi::where('nama_channel', 'Di Tempat')->first();
        if (!$channel) {
            return back()->withInput()->with('error', 'Channel reservasi "Di Tempat" belum tersedia di master.');
        }

        $malam = max(1, Carbon::parse($request->tgl_checkin_rencana)->diffInDays(Carbon::parse($request->tgl_checkout_rencana)));

        try {
            $reservasi = DB::transaction(function () use ($request, $channel, $malam) {
                $kamars = Kamar::with('tipeKamar')
                    ->whereIn('id_kamar', $request->kamar_ids)
                    ->lockForUpdate()
                    ->get();

                if ($kamars->count() !== count($request->kamar_ids)) {
                    throw new \RuntimeException('Salah satu kamar yang dipilih tidak ditemukan.');
                }

                foreach ($kamars as $kamar) {
                    if ($kamar->status_kamar !== 'Tersedia') {
                        throw new \RuntimeException("Kamar {$kamar->nomor_kamar} sudah tidak tersedia.");
                    }
                }

                $totalHargaKamar = 0;
                $itemsDetail = [];
                foreach ($kamars as $kamar) {
                    $hargaMalam = (int) ($kamar->tipeKamar->harga_per_malam ?? 0);
                    $subtotal = $hargaMalam * $malam;
                    $totalHargaKamar += $subtotal;

                    $itemsDetail[] = [
                        'kamar'            => $kamar,
                        'harga_saat_pesan' => $hargaMalam,
                        'subtotal'         => $subtotal,
                    ];
                }

                $reservasi = Reservasi::create([
                    'kode_booking'         => $this->generateKodeBooking('WLK'),
                    'id_tamu'              => $request->id_tamu,
                    'id_channel'           => $channel->id_channel,
                    'id_pegawai'           => Auth::id(),
                    'id_metode_bayar_awal' => $request->id_metode_bayar_awal,
                    'tgl_pesan'            => now(),
                    'tgl_checkin_rencana'  => $request->tgl_checkin_rencana,
                    'tgl_checkout_rencana' => $request->tgl_checkout_rencana,
                    'total_harga_kamar'    => $totalHargaKamar,
                    'nominal_bayar_awal'   => $totalHargaKamar,
                    'sisa_tagihan_kamar'   => 0,
                    'bukti_bayar'          => null,
                    'status_bayar_kamar'   => 'Lunas',
                    'status_reservasi'     => 'Confirmed',
                ]);

                foreach ($itemsDetail as $item) {
                    DetailReservasi::create([
                        'id_reservasi'     => $reservasi->id_reservasi,
                        'id_kamar'         => $item['kamar']->id_kamar,
                        'harga_saat_pesan' => $item['harga_saat_pesan'],
                        'subtotal'         => $item['subtotal'],
                    ]);

                    $item['kamar']->update(['status_kamar' => 'Dipesan']);
                }

                return $reservasi;
            });

            return redirect()->route('reservasi.index')
                ->with('success', "Reservasi walk-in {$reservasi->kode_booking} berhasil dicatat dan lunas.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Verifikasi DP 30% Reservasi Online oleh Resepsionis (Setujui / Tolak)
     */
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'keputusan' => 'required|in:setujui,tolak',
        ]);

        try {
            $hasil = DB::transaction(function () use ($request, $id) {
                $reservasi = Reservasi::with('detailReservasi.kamar')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($reservasi->status_reservasi !== 'Pending') {
                    throw new \RuntimeException('Hanya reservasi berstatus Pending yang dapat diverifikasi.');
                }

                if ($request->keputusan === 'setujui') {
                    foreach ($reservasi->detailReservasi as $detail) {
                        $kamar = Kamar::lockForUpdate()->findOrFail($detail->id_kamar);
                        if ($kamar->status_kamar !== 'Tersedia') {
                            throw new \RuntimeException("Kamar {$kamar->nomor_kamar} sudah terpakai status {$kamar->status_kamar}.");
                        }
                    }

                    foreach ($reservasi->detailReservasi as $detail) {
                        Kamar::where('id_kamar', $detail->id_kamar)
                            ->update(['status_kamar' => 'Dipesan']);
                    }

                    $reservasi->update([
                        'id_pegawai'         => Auth::id(),
                        'status_bayar_kamar' => 'DP Lunas',
                        'status_reservasi'   => 'Confirmed',
                    ]);

                    return "Reservasi {$reservasi->kode_booking} disetujui (DP Lunas) dan kamar kini berstatus Dipesan.";
                }

                $reservasi->update([
                    'id_pegawai'       => Auth::id(),
                    'status_reservasi' => 'Batal',
                ]);

                return "Reservasi {$reservasi->kode_booking} ditolak dan ditandai Batal.";
            });

            return redirect()->route('reservasi.index')->with('success', $hasil);
        } catch (\RuntimeException $e) {
            return redirect()->route('reservasi.index')->with('error', $e->getMessage());
        }
    }

    private function generateKodeBooking(string $prefix): string
    {
        return $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
    }
}
