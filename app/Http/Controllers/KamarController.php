<?php

namespace App\Http\Controllers;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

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
        $data = $request->validate([
            'id_tipe' => 'required|exists:tipe_kamar,id_tipe',
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar',
            'lantai' => 'required|integer|min:1|max:255',
            'status_kamar' => 'required|in:Tersedia,Dipesan,Terisi,Kotor,Sedang Dibersihkan',
        ]);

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
        ->where('status_kamar', 'Tersedia')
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

        $data = $request->validate([
            'id_tipe' => 'required|exists:tipe_kamar,id_tipe',
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar,'
                . $id . ',id_kamar',
            'lantai' => 'required|integer|min:1|max:255',
            'status_kamar' => 'required|in:Tersedia,Dipesan,Terisi,Kotor,Sedang Dibersihkan',
        ]);

        $kamar->update($data);

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.p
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

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');

    }
}
