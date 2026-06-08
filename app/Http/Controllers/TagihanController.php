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
        $pelanggan = Pelanggan::all();

        return view(
            'tagihan.create',
            compact('pelanggan')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'pelanggan_id' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
            'jumlah_tagihan' => 'required',
            'jatuh_tempo' => 'required'

        ]);

        Tagihan::create($request->all());

        return redirect()
            ->route('tagihan.index')
            ->with(
                'success',
                'Tagihan berhasil ditambahkan'
            );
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

    public function update(
        Request $request,
        $id
    )
    {
        $tagihan = Tagihan::findOrFail($id);

        $tagihan->update(
            $request->all()
        );

        return redirect()
            ->route('tagihan.index')
            ->with(
                'success',
                'Tagihan berhasil diperbarui'
            );
    }

    public function destroy($id)
    {
        Tagihan::findOrFail($id)
            ->delete();

        return redirect()
            ->route('tagihan.index')
            ->with(
                'success',
                'Tagihan berhasil dihapus'
            );
    }
}