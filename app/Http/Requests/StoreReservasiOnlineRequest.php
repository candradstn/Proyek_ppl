<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservasiOnlineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nik_ktp'              => 'required|digits:16',
            'nama_lengkap'         => 'required|string|min:3|max:100',
            'no_hp'                => 'required|string|min:10|max:20',
            'alamat'               => 'nullable|string|max:500',
            'tgl_checkin_rencana'  => 'required|date|after_or_equal:today',
            'tgl_checkout_rencana' => 'required|date|after:tgl_checkin_rencana',
            'kamar_ids'            => 'required|array|min:1',
            'kamar_ids.*'          => 'integer|exists:kamar,id_kamar',
            'id_metode_bayar_awal' => 'required|integer|exists:metode_pembayaran,id_metode',
            'bukti_bayar'          => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nik_ktp.required'              => 'NIK KTP wajib diisi.',
            'nik_ktp.digits'                => 'NIK KTP harus tepat 16 digit angka.',
            'nama_lengkap.required'         => 'Nama lengkap wajib diisi.',
            'no_hp.required'                => 'Nomor HP wajib diisi.',
            'tgl_checkin_rencana.required'  => 'Tanggal rencana check-in wajib diisi.',
            'tgl_checkin_rencana.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'tgl_checkout_rencana.required' => 'Tanggal rencana check-out wajib diisi.',
            'tgl_checkout_rencana.after'    => 'Tanggal check-out harus setelah tanggal check-in.',
            'kamar_ids.required'            => 'Pilih minimal satu kamar yang tersedia.',
            'id_metode_bayar_awal.required' => 'Pilih metode pembayaran DP.',
            'bukti_bayar.required'          => 'Bukti pembayaran DP 30% wajib diunggah.',
            'bukti_bayar.mimes'             => 'Bukti bayar harus berupa file JPG, JPEG, PNG, atau PDF.',
            'bukti_bayar.max'               => 'Ukuran bukti bayar maksimal 2 MB.',
        ];
    }
}
