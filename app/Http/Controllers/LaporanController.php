<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $tanggalMulai   = $request->query('tanggal_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->query('tanggal_selesai', Carbon::now()->toDateString());

        // 1. Rekapitulasi Pendapatan per Channel Reservasi (dari Check-Out selesai)
        $rekapChannel = DB::table('channel_reservasi')
            ->leftJoin('reservasi', 'channel_reservasi.id_channel', '=', 'reservasi.id_channel')
            ->leftJoin('check_in', 'reservasi.id_reservasi', '=', 'check_in.id_reservasi')
            ->leftJoin('check_out', function ($join) use ($tanggalMulai, $tanggalSelesai) {
                $join->on('check_in.id_checkin', '=', 'check_out.id_checkin')
                    ->whereDate('check_out.waktu_checkout_aktual', '>=', $tanggalMulai)
                    ->whereDate('check_out.waktu_checkout_aktual', '<=', $tanggalSelesai);
            })
            ->select(
                'channel_reservasi.id_channel',
                'channel_reservasi.nama_channel',
                'channel_reservasi.skema_bayar_awal',
                DB::raw('COUNT(check_out.id_checkout) as jumlah_checkout'),
                DB::raw('COALESCE(SUM(check_out.total_biaya_kamar), 0) as total_kamar'),
                DB::raw('COALESCE(SUM(check_out.total_denda_folio), 0) as total_denda'),
                DB::raw('COALESCE(SUM(check_out.total_keseluruhan), 0) as total_pendapatan')
            )
            ->groupBy(
                'channel_reservasi.id_channel',
                'channel_reservasi.nama_channel',
                'channel_reservasi.skema_bayar_awal'
            )
            ->orderByDesc('total_pendapatan')
            ->get();

        // 2. Rekapitulasi Pelanggaran & Kerusakan (detail_folio + jenis_denda)
        $rekapDenda = DB::table('detail_folio')
            ->join('jenis_denda', 'detail_folio.id_jenis_denda', '=', 'jenis_denda.id_jenis_denda')
            ->whereDate('detail_folio.waktu_kejadian', '>=', $tanggalMulai)
            ->whereDate('detail_folio.waktu_kejadian', '<=', $tanggalSelesai)
            ->select(
                'jenis_denda.id_jenis_denda',
                'jenis_denda.nama_item',
                'jenis_denda.kategori',
                DB::raw('COUNT(detail_folio.id_detail_folio) as frekuensi_kejadian'),
                DB::raw('COALESCE(SUM(detail_folio.jumlah), 0) as total_unit'),
                DB::raw('COALESCE(SUM(detail_folio.subtotal), 0) as total_nominal')
            )
            ->groupBy(
                'jenis_denda.id_jenis_denda',
                'jenis_denda.nama_item',
                'jenis_denda.kategori'
            )
            ->orderByDesc('total_nominal')
            ->get();

        // 3. Rekapitulasi Kinerja Pembersihan Housekeeping (cleaning_kamar + users)
        $rekapHousekeeping = DB::table('cleaning_kamar')
            ->join('users', 'cleaning_kamar.id_pegawai_hk', '=', 'users.id')
            ->where('cleaning_kamar.status_cleaning', 'Selesai')
            ->whereDate('cleaning_kamar.waktu_selesai', '>=', $tanggalMulai)
            ->whereDate('cleaning_kamar.waktu_selesai', '<=', $tanggalSelesai)
            ->select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(cleaning_kamar.id_cleaning) as total_kamar_dibersihkan')
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_kamar_dibersihkan')
            ->get();

        // Ringkasan Total untuk Kartu KPI
        $ringkasan = [
            'total_checkout'    => $rekapChannel->sum('jumlah_checkout'),
            'total_kamar'       => $rekapChannel->sum('total_kamar'),
            'total_denda'       => $rekapChannel->sum('total_denda'),
            'total_pendapatan'  => $rekapChannel->sum('total_pendapatan'),
            'total_cleaning'    => $rekapHousekeeping->sum('total_kamar_dibersihkan'),
        ];

        return view('laporan.index', compact(
            'tanggalMulai',
            'tanggalSelesai',
            'rekapChannel',
            'rekapDenda',
            'rekapHousekeeping',
            'ringkasan'
        ));
    }
}
