<?php

namespace App\Http\Controllers;

use App\Models\ChannelReservasi;
use App\Models\CheckOut;
use App\Models\CleaningKamar;
use App\Models\Folio;
use App\Models\JenisDenda;
use App\Models\Kamar;
use App\Models\MetodePembayaran;
use App\Models\Reservasi;
use App\Models\Tamu;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard (Admin atau Resepsionis).
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (session('user_role') === 'admin') {
            $totalTipeKamar = TipeKamar::count();
            $totalKamar = Kamar::count();
            $totalTamu = Tamu::count();
            $totalMetodePembayaran = MetodePembayaran::count();
            $totalChannelReservasi = ChannelReservasi::count();
            $totalJenisDenda = JenisDenda::count();

            return view('home', compact(
                'totalTipeKamar',
                'totalKamar',
                'totalTamu',
                'totalMetodePembayaran',
                'totalChannelReservasi',
                'totalJenisDenda'
            ));
        }
        $reservasiAktif = Reservasi::whereIn(
            'status_reservasi',
            ['Confirmed', 'Checked-In']
        )->count();

        $checkOutHariIni = CheckOut::whereDate(
            'waktu_checkout_aktual',
            now()->toDateString()
        )->count();

        $folioAktif = Folio::where('status_folio', 'Aktif')->count();

        $kamarPerluDibersihkan = CleaningKamar::whereIn(
            'status_cleaning',
            ['Menunggu', 'Sedang Dikerjakan']
        )->count();

        return view('home', compact(
            'reservasiAktif',
            'checkOutHariIni',
            'folioAktif',
            'kamarPerluDibersihkan'
        ));
    }
}
