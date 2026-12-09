<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Validasi alamat email dengan pesan Bahasa Indonesia.
     */
    protected function validateEmail(Request $request)
    {
        $request->validate(
            ['email' => 'required|email'],
            [
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
            ]
        );
    }

    /**
     * Override respons sukses agar menampilkan pesan Bahasa Indonesia.
     */
    protected function sendResetLinkResponse(Request $request, $response)
    {
        $pesan = 'Link reset password telah dikirim ke email Anda. Silakan cek kotak masuk Anda.';

        if ($request->wantsJson()) {
            return new JsonResponse(['message' => $pesan], 200);
        }

        return back()->with('status', $pesan);
    }

    /**
     * Override respons gagal agar menampilkan pesan Bahasa Indonesia.
     */
    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        if ($response === Password::INVALID_USER) {
            $pesan = 'Kami tidak dapat menemukan akun dengan alamat email tersebut.';
        } elseif ($response === Password::RESET_THROTTLED) {
            $pesan = 'Mohon tunggu sebentar sebelum mencoba mengirim ulang.';
        } else {
            $pesan = 'Gagal mengirim link reset password. Silakan coba lagi.';
        }

        if ($request->wantsJson()) {
            throw ValidationException::withMessages([
                'email' => [$pesan],
            ]);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $pesan]);
    }
}
