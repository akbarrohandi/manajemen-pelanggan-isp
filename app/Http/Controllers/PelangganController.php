<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::latest()->paginate(1);

        return view(
            'pelanggan.index',
            compact('pelanggan')
        );
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'nama_pelanggan' => 'required',
            'nomor_telepon' => 'required',
            'alamat' => 'required',
            'paket_internet' => 'required',
            'harga_paket' => 'required'

        ]);

        Pelanggan::create($request->all());

        return redirect()
            ->route('pelanggan.index')
            ->with('success','Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view(
            'pelanggan.edit',
            compact('pelanggan')
        );
    }

    public function update(Request $request,$id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update($request->all());

        return redirect()
            ->route('pelanggan.index')
            ->with('success','Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pelanggan::findOrFail($id)->delete();

        return redirect()
            ->route('pelanggan.index')
            ->with('success','Data berhasil dihapus');
    }
}