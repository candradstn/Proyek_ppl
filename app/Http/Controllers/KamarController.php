<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $data = Kamar::with('tipeKamar')
            ->when($search, function ($query, $search) {
                $query->where('nomor_kamar', 'ILIKE', "%{$search}%")
                    ->orWhere('status_kamar', 'ILIKE', "%{$search}%");
            })
            ->orderBy('nomor_kamar')
            ->paginate(10)
            ->withQueryString();

        return view('master.kamar.index', compact('data', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipeKamars = TipeKamar::orderBy('nama_tipe')->get();

        return view('master.kamar.create', compact('tipeKamars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateKamar($request);
        $data = $this->prosesUploadFoto($request, $data);

        Kamar::create($data);

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kamar = Kamar::with('tipeKamar')
            ->where('status_kamar', '!=', 'Maintenance')
            ->findOrFail($id);

        return view('katalog.detail', compact('kamar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kamar = Kamar::findOrFail($id);
        $tipeKamars = TipeKamar::orderBy('nama_tipe')->get();

        return view('master.kamar.edit', compact('kamar', 'tipeKamars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kamar = Kamar::findOrFail($id);

        $data = $this->validateKamar($request, $id);
        $data = $this->prosesUploadFoto($request, $data, $kamar);

        $kamar->update($data);

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kamar = Kamar::findOrFail($id);

        if (
            $kamar->detailReservasi()->exists()
            || $kamar->cleaningKamar()->exists()
            || $kamar->status_kamar !== 'Tersedia'
        ) {
            return redirect()->route('kamar.index')
                ->with('error', 'Kamar tidak dapat dihapus karena sudah digunakan atau masih berstatus operasional.');
        }

        $kamar->delete();

        foreach ($this->daftarKolomFoto() as $kolom) {
            $this->hapusFileFoto($kamar->$kolom);
        }

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    /**
     * Daftar kolom foto kamar (Foto 1 sampai Foto 5).
     */
    private function daftarKolomFoto(): array
    {
        return ['foto', 'foto_2', 'foto_3', 'foto_4', 'foto_5'];
    }

    /**
     * Validasi input form tambah dan ubah kamar beserta 5 slot foto opsional.
     */
    private function validateKamar(Request $request, ?string $id = null): array
    {
        $uniqueNomor = 'required|string|max:10|unique:kamar,nomor_kamar';
        if ($id !== null) {
            $uniqueNomor = $uniqueNomor.','.$id.',id_kamar';
        }

        $rules = [
            'id_tipe' => 'required|exists:tipe_kamar,id_tipe',
            'nomor_kamar' => $uniqueNomor,
            'lantai' => 'required|integer|min:1|max:255',
            'status_kamar' => 'required|in:Tersedia,Dipesan,Terisi,Kotor,Sedang Dibersihkan',
        ];

        $messages = [
            'id_tipe.required' => 'Tipe kamar wajib dipilih.',
            'id_tipe.exists' => 'Tipe kamar yang dipilih tidak valid.',
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.max' => 'Nomor kamar maksimal 10 karakter.',
            'nomor_kamar.unique' => 'Nomor kamar sudah terdaftar.',
            'lantai.required' => 'Lantai kamar wajib diisi.',
            'lantai.integer' => 'Lantai kamar harus berupa angka.',
            'lantai.min' => 'Lantai kamar minimal 1.',
            'lantai.max' => 'Lantai kamar maksimal 255.',
            'status_kamar.required' => 'Status kamar wajib dipilih.',
            'status_kamar.in' => 'Status kamar yang dipilih tidak valid.',
        ];

        foreach ($this->daftarKolomFoto() as $index => $kolom) {
            $nomor = $index + 1;
            $rules[$kolom] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
            $messages[$kolom.'.image'] = 'Foto '.$nomor.' harus berupa gambar.';
            $messages[$kolom.'.mimes'] = 'Foto '.$nomor.' harus berformat JPG, JPEG, PNG, atau WEBP.';
            $messages[$kolom.'.max'] = 'Ukuran Foto '.$nomor.' maksimal 2 MB.';
        }

        return $request->validate($rules, $messages);
    }

    /**
     * Simpan file foto baru ke public/images/kamar dan hapus foto lama saat diperbarui.
     */
    private function prosesUploadFoto(Request $request, array $data, ?Kamar $kamar = null): array
    {
        $folderTujuan = public_path('images/kamar');
        if (! is_dir($folderTujuan)) {
            mkdir($folderTujuan, 0775, true);
        }

        foreach ($this->daftarKolomFoto() as $kolom) {
            unset($data[$kolom]);

            if ($request->hasFile($kolom)) {
                if ($kamar) {
                    $this->hapusFileFoto($kamar->$kolom);
                }

                $file = $request->file($kolom);
                $ekstensi = $file->getClientOriginalExtension() ?: ($file->extension() ?: 'jpg');
                $namaFile = 'kamar-'.time().'-'.Str::random(8).'.'.$ekstensi;
                $file->move($folderTujuan, $namaFile);

                $data[$kolom] = 'images/kamar/'.$namaFile;
            }
        }

        return $data;
    }

    /**
     * Hapus file foto lama di folder public/images/kamar (kecuali foto default).
     */
    private function hapusFileFoto(?string $pathRelatif): void
    {
        if (! $pathRelatif || $pathRelatif === 'images/kamar/standart.jpg') {
            return;
        }

        $pathFile = public_path($pathRelatif);
        if (file_exists($pathFile) && is_file($pathFile)) {
            unlink($pathFile);
        }
    }
}
