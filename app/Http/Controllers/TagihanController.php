<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with('pelanggan')
            ->latest()
            ->paginate(10);

        return view(
            'tagihan.index',
            compact('tagihan')
        );
    }

    public function create()
    {
        if (auth()->user()->role != 'administrator') {
            abort(403);
        }

        $pelanggan = Pelanggan::all();

        return view(
            'tagihan.create',
            compact('pelanggan')
        );
    }

    public function store(Request $request)
    {
        if (auth()->user()->role != 'administrator') {
            abort(403);
        }

        $request->validate([
            'pelanggan_id'   => 'required',
            'bulan'          => 'required',
            'tahun'          => 'required',
            'jumlah_tagihan' => 'required|numeric',
            'jatuh_tempo'    => 'required',
            'status_bayar'   => 'required'
        ]);

        Tagihan::create([
            'pelanggan_id'   => $request->pelanggan_id,
            'bulan'          => $request->bulan,
            'tahun'          => $request->tahun,
            'jumlah_tagihan' => $request->jumlah_tagihan,
            'jatuh_tempo'    => $request->jatuh_tempo,
            'status_bayar'   => $request->status_bayar
        ]);

        return redirect()
            ->route('tagihan.index')
            ->with('success', 'Tagihan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tagihan = Tagihan::findOrFail($id);

        $pelanggan = Pelanggan::all();

        return view(
            'tagihan.edit',
            compact(
                'tagihan',
                'pelanggan'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pelanggan_id'   => 'required',
            'bulan'          => 'required',
            'tahun'          => 'required',
            'jumlah_tagihan' => 'required|numeric',
            'jatuh_tempo'    => 'required',
            'status_bayar'   => 'required'
        ]);

        $tagihan = Tagihan::findOrFail($id);

        $tagihan->update([
            'pelanggan_id'   => $request->pelanggan_id,
            'bulan'          => $request->bulan,
            'tahun'          => $request->tahun,
            'jumlah_tagihan' => $request->jumlah_tagihan,
            'jatuh_tempo'    => $request->jatuh_tempo,
            'status_bayar'   => $request->status_bayar
        ]);

        return redirect()
            ->route('tagihan.index')
            ->with('success', 'Tagihan berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (auth()->user()->role != 'administrator') {
            abort(403);
        }

        $tagihan = Tagihan::findOrFail($id);

        $tagihan->delete();

        return redirect()
            ->route('tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus');
    }
}