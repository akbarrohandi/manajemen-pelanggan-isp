@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header">

        <h4 class="mb-0">
            Tambah Pelanggan
        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('pelanggan.store') }}"
              method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nama Pelanggan
                    </label>

                    <input type="text"
                           name="nama_pelanggan"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nomor Telepon
                    </label>

                    <input type="text"
                           name="nomor_telepon"
                           class="form-control"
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
                    class="form-control"
                    required></textarea>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Paket Internet
                    </label>

                    <select
                        name="paket_internet"
                        class="form-select">

                        <option value="10 Mbps">
                            10 Mbps
                        </option>

                        <option value="20 Mbps">
                            20 Mbps
                        </option>

                        <option value="30 Mbps">
                            30 Mbps
                        </option>

                        <option value="50 Mbps">
                            50 Mbps
                        </option>

                        <option value="100 Mbps">
                            100 Mbps
                        </option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Harga Paket
                    </label>

                    <input type="number"
                           name="harga_paket"
                           class="form-control"
                           required>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Status Pelanggan
                </label>

                <select
                    name="status_pelanggan"
                    class="form-select">

                    <option value="aktif">
                        Aktif
                    </option>

                    <option value="suspend">
                        Suspend
                    </option>

                    <option value="putus">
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

                Simpan

            </button>

        </form>

    </div>

</div>

@endsection