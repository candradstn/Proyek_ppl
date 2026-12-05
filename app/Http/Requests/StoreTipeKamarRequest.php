<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTipeKamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_tipe'       => 'required|string|max:50|unique:tipe_kamar,nama_tipe',
            'kapasitas_tamu'  => 'required|integer|min:1|max:10',
            'harga_per_malam' => 'required|integer|min:50000',
            'fasilitas'       => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tipe.required'       => 'Nama tipe kamar wajib diisi.',
            'nama_tipe.unique'         => 'Nama tipe kamar sudah terdaftar.',
            'kapasitas_tamu.required'  => 'Kapasitas tamu wajib diisi.',
            'kapasitas_tamu.min'       => 'Kapasitas minimal 1 orang.',
            'harga_per_malam.required' => 'Harga per malam wajib diisi.',
            'harga_per_malam.min'      => 'Harga per malam minimal Rp 50.000.',
        ];
    }
}
