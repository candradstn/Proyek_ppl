<?php

namespace App\Http\Controllers;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $data = MetodePembayaran::when($search, function ($query, $search) {
                $query->where('nama_metode', 'ILIKE', "%{$search}%")
                    ->orWhere('nomor_rekening', 'ILIKE', "%{$search}%");
            })
            ->orderBy('nama_metode')
            ->paginate(10)
            ->withQueryString();

        return view(
            'master.metode-pembayaran.index',
            compact('data', 'search')
        );

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('master.metode-pembayaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_metode' => 'required|string|max:50',
            'nomor_rekening' => 'nullable|string|max:50',
        ]);

        MetodePembayaran::create($data);

        return redirect()->route('metode-pembayaran.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $metodePembayaran = MetodePembayaran::findOrFail($id);

        return view('master.metode-pembayaran.edit', compact('metodePembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $metodePembayaran = MetodePembayaran::findOrFail($id);

        $data = $request->validate([
            'nama_metode' => 'required|string|max:50',
            'nomor_rekening' => 'nullable|string|max:50',
        ]);

        $metodePembayaran->update($data);

        return redirect()->route('metode-pembayaran.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $metodePembayaran = MetodePembayaran::findOrFail($id);

        if (
            $metodePembayaran->reservasi()->exists()
            || $metodePembayaran->checkIn()->exists()
            || $metodePembayaran->checkOut()->exists()
        ) {
            return redirect()->route('metode-pembayaran.index')
                ->with('error', 'Metode pembayaran tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $metodePembayaran->delete();

        return redirect()->route('metode-pembayaran.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
