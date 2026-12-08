<?php

namespace App\Http\Controllers;

use App\Models\ChannelReservasi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ChannelReservasiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $channels = ChannelReservasi::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_channel', 'ILIKE', "%{$search}%");
            })
            ->orderBy('id_channel')
            ->paginate(10)
            ->withQueryString();

        return view('channel-reservasi.index', compact('channels', 'search'));
    }

    public function create()
    {
        return view('channel-reservasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_channel'     => 'required|string|max:50|unique:channel_reservasi,nama_channel',
            'skema_bayar_awal' => 'required|in:Lunas,DP',
            'persen_bayar_awal'=> 'required|integer|min:1|max:100',
        ], [
            'nama_channel.required'      => 'Nama channel reservasi wajib diisi.',
            'nama_channel.max'           => 'Nama channel maksimal 50 karakter.',
            'nama_channel.unique'        => 'Nama channel sudah terdaftar.',
            'skema_bayar_awal.required'  => 'Skema bayar awal wajib dipilih.',
            'skema_bayar_awal.in'        => 'Skema bayar awal harus Lunas atau DP.',
            'persen_bayar_awal.required' => 'Persentase bayar awal wajib diisi.',
            'persen_bayar_awal.integer'  => 'Persentase harus berupa angka bulat.',
            'persen_bayar_awal.min'      => 'Persentase minimal 1%.',
            'persen_bayar_awal.max'      => 'Persentase maksimal 100%.',
        ]);

        ChannelReservasi::create($validated);

        return redirect()->route('channel-reservasi.index')
            ->with('success', 'Channel reservasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $channel = ChannelReservasi::findOrFail($id);
        return view('channel-reservasi.edit', compact('channel'));
    }

    public function update(Request $request, $id)
    {
        $channel = ChannelReservasi::findOrFail($id);

        $validated = $request->validate([
            'nama_channel'     => 'required|string|max:50|unique:channel_reservasi,nama_channel,' . $id . ',id_channel',
            'skema_bayar_awal' => 'required|in:Lunas,DP',
            'persen_bayar_awal'=> 'required|integer|min:1|max:100',
        ], [
            'nama_channel.required'      => 'Nama channel reservasi wajib diisi.',
            'nama_channel.max'           => 'Nama channel maksimal 50 karakter.',
            'nama_channel.unique'        => 'Nama channel sudah terdaftar.',
            'skema_bayar_awal.required'  => 'Skema bayar awal wajib dipilih.',
            'persen_bayar_awal.required' => 'Persentase bayar awal wajib diisi.',
            'persen_bayar_awal.min'      => 'Persentase minimal 1%.',
            'persen_bayar_awal.max'      => 'Persentase maksimal 100%.',
        ]);

        $channel->update($validated);

        return redirect()->route('channel-reservasi.index')
            ->with('success', 'Channel reservasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $channel = ChannelReservasi::findOrFail($id);

        if ($channel->reservasi()->exists()) {
            return redirect()->route('channel-reservasi.index')
                ->with('error', 'Channel tidak dapat dihapus karena sudah digunakan pada data reservasi.');
        }

        try {
            $channel->delete();
            return redirect()->route('channel-reservasi.index')
                ->with('success', 'Channel reservasi berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('channel-reservasi.index')
                ->with('error', 'Gagal menghapus channel karena masih terhubung dengan transaksi.');
        }
    }
}
