<?php

namespace App\Http\Requests;

use App\Models\Reservasi;
use Illuminate\Foundation\Http\FormRequest;

class StoreCheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reservasi = Reservasi::find($this->route('id'));
        $perluPelunasan = $reservasi && (int) $reservasi->sisa_tagihan_kamar > 0;

        return [
            'jenis_dokumen_jaminan' => 'required|in:KTP,SIM,Paspor',
            'nomor_dokumen_jaminan' => 'required|string|min:6|max:50',
            'id_metode_pelunasan'   => $perluPelunasan
                ? 'required|integer|exists:metode_pembayaran,id_metode'
                : 'nullable|integer|exists:metode_pembayaran,id_metode',
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_dokumen_jaminan.required' => 'Jenis dokumen jaminan wajib dipilih.',
            'jenis_dokumen_jaminan.in'       => 'Jenis dokumen jaminan harus KTP, SIM, atau Paspor.',
            'nomor_dokumen_jaminan.required' => 'Nomor dokumen jaminan wajib diisi.',
            'nomor_dokumen_jaminan.min'      => 'Nomor dokumen jaminan minimal 6 karakter.',
            'id_metode_pelunasan.required'   => 'Metode pelunasan sisa tagihan wajib dipilih untuk reservasi online.',
        ];
    }
}
