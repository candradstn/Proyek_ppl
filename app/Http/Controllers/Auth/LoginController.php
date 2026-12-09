<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserRole;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred)) {
            $request->session()->regenerate();

            $userRole = UserRole::with('role')->where('user_id', Auth::id())->first();
            $namaRole = strtolower(trim($userRole?->role?->nama_role ?? ''));

            session([
                'user_role_id' => $userRole?->role_id,
                'user_role'    => $namaRole,
            ]);

            if ($namaRole === 'resepsionis') {
                return redirect()->route('reservasi.index')
                    ->with('success', 'Login berhasil!');
            }

            if ($namaRole === 'tamu') {
                $tujuan = Route::has('katalog') ? route('katalog') : route('booking.index');
                return redirect()->intended($tujuan)
                    ->with('success', 'Login berhasil! Selamat datang.');
            }

            if ($namaRole === 'housekeeper') {
                return redirect('/cleaning')
                    ->with('success', 'Login berhasil!');
            }

            return redirect()->intended('/dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah keluar.');
    }
}
