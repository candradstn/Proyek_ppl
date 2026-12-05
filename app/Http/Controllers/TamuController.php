<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTamuRequest;
use App\Http\Requests\UpdateTamuRequest;
use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $data = Tamu::with('user')
            ->withCount('reservasi')
            ->when($search, function ($query, $search) {
                $query->where('nik_ktp', 'ILIKE', "%{$search}%")
                      ->orWhere('nama_lengkap', 'ILIKE', "%{$search}%")
                      ->orWhere('no_hp', 'ILIKE', "%{$search}%")
                      ->orWhere('email', 'ILIKE', "%{$search}%");
            })
            ->orderByDesc('id_tamu')
            ->paginate(10)
            ->withQueryString();

        return view('master.tamu.index', compact('data', 'search'));
    }

    public function create()
    {
        return view('master.tamu.create');
    }

    public function store(StoreTamuRequest $request)
    {
        Tamu::create($request->validated());

        return redirect()->route('tamu.index')
            ->with('success', 'Data tamu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tamu = Tamu::findOrFail($id);

        return view('master.tamu.edit', compact('tamu'));
    }

    public function update(UpdateTamuRequest $request, $id)
    {
        $tamu = Tamu::findOrFail($id);
        $tamu->update($request->validated());

        return redirect()->route('tamu.index')
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tamu = Tamu::findOrFail($id);

        if ($tamu->reservasi()->exists()) {
            return redirect()->route('tamu.index')
                ->with('error', 'Data tamu "' . $tamu->nama_lengkap . '" tidak dapat dihapus karena sudah memiliki riwayat reservasi.');
        }

        $tamu->delete();

        return redirect()->route('tamu.index')
            ->with('success', 'Data tamu berhasil dihapus.');
    }
}
