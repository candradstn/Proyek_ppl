<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipeKamarRequest;
use App\Http\Requests\UpdateTipeKamarRequest;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class TipeKamarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $data = TipeKamar::withCount('kamar')
            ->when($search, function ($query, $search) {
                $query->where('nama_tipe', 'ILIKE', "%{$search}%")
                      ->orWhere('fasilitas', 'ILIKE', "%{$search}%");
            })
            ->orderBy('harga_per_malam')
            ->paginate(10)
            ->withQueryString();

        return view('master.tipe-kamar.index', compact('data', 'search'));
    }

    public function create()
    {
        return view('master.tipe-kamar.create');
    }

    public function store(StoreTipeKamarRequest $request)
    {
        TipeKamar::create($request->validated());

        return redirect()->route('tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tipe = TipeKamar::findOrFail($id);

        return view('master.tipe-kamar.edit', compact('tipe'));
    }

    public function update(UpdateTipeKamarRequest $request, $id)
    {
        $tipe = TipeKamar::findOrFail($id);
        $tipe->update($request->validated());

        return redirect()->route('tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tipe = TipeKamar::findOrFail($id);

        if ($tipe->kamar()->exists()) {
            return redirect()->route('tipe-kamar.index')
                ->with('error', 'Tipe kamar "' . $tipe->nama_tipe . '" tidak dapat dihapus karena masih digunakan oleh data kamar.');
        }

        $tipe->delete();

        return redirect()->route('tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil dihapus.');
    }
}
