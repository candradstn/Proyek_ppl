<?php

namespace App\Http\Controllers;

use App\Models\JenisDenda;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class JenisDendaController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->query('search');
        $kategori = $request->query('kategori');

        $jenisDenda = JenisDenda::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_item', 'ILIKE', "%{$search}%");
            })
            ->when($kategori, function ($query, $kategori) {
                $query->where('kategori', $kategori);
            })
            ->orderBy('kategori')
            ->orderBy('nama_item')
            ->paginate(10)
            ->withQueryString();

        return view('jenis-denda.index', compact('jenisDenda', 'search', 'kategori'));
    }

    public function create()
    {
        return view('jenis-denda.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_item'     => 'required|string|max:100|unique:jenis_denda,nama_item',
            'kategori'      => 'required|in:Pelanggaran,Kerusakan',
            'nominal_denda' => 'required|integer|min:1000',
        ], [
            'nama_item.required'     => 'Nama item denda wajib diisi.',
            'nama_item.max'          => 'Nama item denda maksimal 100 karakter.',
            'nama_item.unique'       => 'Nama item denda sudah terdaftar.',
            'kategori.required'      => 'Kategori denda wajib dipilih.',
            'kategori.in'            => 'Kategori harus Pelanggaran atau Kerusakan.',
            'nominal_denda.required' => 'Nominal denda wajib diisi.',
            'nominal_denda.integer'  => 'Nominal denda harus berupa angka bulat.',
            'nominal_denda.min'      => 'Nominal denda minimal Rp 1.000.',
        ]);

        JenisDenda::create($validated);

        return redirect()->route('jenis-denda.index')
            ->with('success', 'Data jenis denda berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = JenisDenda::findOrFail($id);
        return view('jenis-denda.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = JenisDenda::findOrFail($id);

        $validated = $request->validate([
            'nama_item'     => 'required|string|max:100|unique:jenis_denda,nama_item,' . $id . ',id_jenis_denda',
            'kategori'      => 'required|in:Pelanggaran,Kerusakan',
            'nominal_denda' => 'required|integer|min:1000',
        ], [
            'nama_item.required'     => 'Nama item denda wajib diisi.',
            'nama_item.max'          => 'Nama item denda maksimal 100 karakter.',
            'nama_item.unique'       => 'Nama item denda sudah terdaftar.',
            'kategori.required'      => 'Kategori denda wajib dipilih.',
            'nominal_denda.required' => 'Nominal denda wajib diisi.',
            'nominal_denda.integer'  => 'Nominal denda harus berupa angka bulat.',
            'nominal_denda.min'      => 'Nominal denda minimal Rp 1.000.',
        ]);

        $item->update($validated);

        return redirect()->route('jenis-denda.index')
            ->with('success', 'Data jenis denda berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = JenisDenda::findOrFail($id);

        if ($item->detailFolio()->exists()) {
            return redirect()->route('jenis-denda.index')
                ->with('error', 'Data tidak dapat dihapus karena sudah pernah digunakan pada transaksi folio tamu.');
        }

        try {
            $item->delete();
            return redirect()->route('jenis-denda.index')
                ->with('success', 'Data jenis denda berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('jenis-denda.index')
                ->with('error', 'Gagal menghapus data karena masih terhubung dengan transaksi lain.');
        }
    }
}
