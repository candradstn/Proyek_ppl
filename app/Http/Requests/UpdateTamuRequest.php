<?php

namespace App\Http\Requests;

use App\Models\Tamu;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTamuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nik_ktp'      => 'required|digits:' . Tamu::PANJANG_NIK . '|unique:tamu,nik_ktp,' . $id . ',id_tamu',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'no_hp'        => 'required|string|min:10|max:20',
            'email'        => 'nullable|email|max:100',
            'alamat'       => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nik_ktp.required'      => 'NIK KTP wajib diisi.',
            'nik_ktp.digits'        => 'NIK KTP harus tepat ' . Tamu::PANJANG_NIK . ' digit angka.',
            'nik_ktp.unique'        => 'NIK KTP sudah terdaftar pada tamu lain.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min'      => 'Nama lengkap minimal 3 karakter.',
            'no_hp.required'        => 'Nomor HP wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
        ];
    }
}
