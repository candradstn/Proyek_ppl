<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserRole;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Override respons setelah reset password berhasil agar session role
     * tersimpan dan pengguna diarahkan sesuai rolenya.
     */
    protected function sendResetResponse(Request $request, $response)
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['message' => trans($response)], 200);
        }

        $userRole = UserRole::with('role')->where('user_id', Auth::id())->first();
        $namaRole = strtolower(trim($userRole?->role?->nama_role ?? ''));

        session([
            'user_role_id' => $userRole?->role_id,
            'user_role' => $namaRole,
        ]);

        if ($namaRole === 'tamu') {
            return redirect()->route('katalog')
                ->with('success', 'Password berhasil diperbarui.');
        }

        if ($namaRole === 'housekeeper') {
            return redirect('/cleaning')
                ->with('success', 'Password berhasil diperbarui.');
        }

        if ($namaRole === 'resepsionis') {
            return redirect()->route('reservasi.index')
                ->with('success', 'Password berhasil diperbarui.');
        }

        if ($namaRole === 'admin') {
            return redirect('/dashboard')
                ->with('success', 'Password berhasil diperbarui.');
        }

        return redirect('/')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
