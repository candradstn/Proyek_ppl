<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservasiWalkInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_tamu'              => 'required|integer|exists:tamu,id_tamu',
            'tgl_checkin_rencana'  => 'required|date|after_or_equal:today',
            'tgl_checkout_rencana' => 'required|date|after:tgl_checkin_rencana',
            'kamar_ids'            => 'required|array|min:1',
            'kamar_ids.*'          => 'integer|exists:kamar,id_kamar',
            'id_metode_bayar_awal' => 'required|integer|exists:metode_pembayaran,id_metode',
        ];
    }

    public function messages(): array
    {
        return [
            'id_tamu.required'              => 'Pilih data tamu terlebih dahulu.',
            'tgl_checkin_rencana.required'  => 'Tanggal check-in wajib diisi.',
            'tgl_checkout_rencana.after'    => 'Tanggal check-out harus setelah tanggal check-in.',
            'kamar_ids.required'            => 'Pilih minimal satu kamar yang tersedia.',
            'id_metode_bayar_awal.required' => 'Pilih metode pembayaran.',
        ];
    }
}
