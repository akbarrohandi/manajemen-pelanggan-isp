<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::latest()->paginate(10);

        return view(
            'pelanggan.index',
            compact('pelanggan')
        );
    }

    public function create()
    {
        if (auth()->user()->role != 'administrator') {
            abort(403);
        }

        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role != 'administrator') {
            abort(403);
        }

        $request->validate([
            'nama_pelanggan'   => 'required',
            'nomor_telepon'    => 'required',
            'alamat'           => 'required',
            'paket_internet'   => 'required',
            'harga_paket'      => 'required|numeric',
            'status_pelanggan' => 'required'
        ]);

        Pelanggan::create([
            'nama_pelanggan'   => $request->nama_pelanggan,
            'nomor_telepon'    => $request->nomor_telepon,
            'alamat'           => $request->alamat,
            'paket_internet'   => $request->paket_internet,
            'harga_paket'      => $request->harga_paket,
            'status_pelanggan' => $request->status_pelanggan
        ]);

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view(
            'pelanggan.edit',
            compact('pelanggan')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan'   => 'required',
            'nomor_telepon'    => 'required',
            'alamat'           => 'required',
            'paket_internet'   => 'required',
            'harga_paket'      => 'required|numeric',
            'status_pelanggan' => 'required'
        ]);

        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update([
            'nama_pelanggan'   => $request->nama_pelanggan,
            'nomor_telepon'    => $request->nomor_telepon,
            'alamat'           => $request->alamat,
            'paket_internet'   => $request->paket_internet,
            'harga_paket'      => $request->harga_paket,
            'status_pelanggan' => $request->status_pelanggan
        ]);

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (auth()->user()->role != 'administrator') {
            abort(403);
        }

        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}