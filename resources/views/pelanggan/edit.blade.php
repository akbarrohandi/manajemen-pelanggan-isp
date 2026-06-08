@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header">

        <h4 class="mb-0">

            Edit Pelanggan

        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('pelanggan.update',$pelanggan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nama Pelanggan
                    </label>

                    <input
                        type="text"
                        name="nama_pelanggan"
                        class="form-control"
                        value="{{ $pelanggan->nama_pelanggan }}"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        name="nomor_telepon"
                        class="form-control"
                        value="{{ $pelanggan->nomor_telepon }}"
                        required>

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="form-control">{{ $pelanggan->alamat }}</textarea>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Paket Internet
                    </label>

                    <input
                        type="text"
                        name="paket_internet"
                        class="form-control"
                        value="{{ $pelanggan->paket_internet }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Harga Paket
                    </label>

                    <input
                        type="number"
                        name="harga_paket"
                        class="form-control"
                        value="{{ $pelanggan->harga_paket }}">

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Status Pelanggan
                </label>

                <select
                    name="status_pelanggan"
                    class="form-select">

                    <option value="aktif"
                        {{ $pelanggan->status_pelanggan == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="suspend"
                        {{ $pelanggan->status_pelanggan == 'suspend' ? 'selected' : '' }}>
                        Suspend
                    </option>

                    <option value="putus"
                        {{ $pelanggan->status_pelanggan == 'putus' ? 'selected' : '' }}>
                        Putus
                    </option>

                </select>

            </div>

            <a href="{{ route('pelanggan.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

            <button
                type="submit"
                class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

@endsection