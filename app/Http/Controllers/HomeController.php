<?php

namespace App\Http\Controllers;
use App\Models\Reservasi;
use App\Models\CheckOut;
use App\Models\Folio;
use App\Models\CleaningKamar;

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
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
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
