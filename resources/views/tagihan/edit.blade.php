@extends('layouts.app')

@section('content')

<div class="table-card">

    <div class="mb-4">

        <h3 class="page-title">
            Edit Tagihan
        </h3>

        <p class="page-subtitle">
            Perbarui informasi tagihan pelanggan.
        </p>

    </div>

    <form action="{{ route('tagihan.update',$tagihan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Pelanggan
                </label>

                <select
                    name="pelanggan_id"
                    class="form-select">

                    @foreach($pelanggan as $item)

                        <option
                            value="{{ $item->id }}"
                            {{ $item->id == $tagihan->pelanggan_id ? 'selected' : '' }}>

                            {{ $item->nama_pelanggan }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Bulan
                </label>

                <input
                    type="text"
                    name="bulan"
                    class="form-control"
                    value="{{ $tagihan->bulan }}">

            </div>

        </div>

        <div class="row">

            <div class="col-md-4 mb-3">

                <label class="form-label">
                    Tahun
                </label>

                <input
                    type="number"
                    name="tahun"
                    class="form-control"
                    value="{{ $tagihan->tahun }}">

            </div>

            <div class="col-md-4 mb-3">

                <label class="form-label">
                    Jumlah Tagihan
                </label>

                <input
                    type="number"
                    name="jumlah_tagihan"
                    class="form-control"
                    value="{{ $tagihan->jumlah_tagihan }}">

            </div>

            <div class="col-md-4 mb-3">

                <label class="form-label">
                    Jatuh Tempo
                </label>

                <input
                    type="date"
                    name="jatuh_tempo"
                    class="form-control"
                    value="{{ $tagihan->jatuh_tempo }}">

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Status Pembayaran
            </label>

            <select
                name="status_bayar"
                class="form-select">

                <option
                    value="belum_bayar"
                    {{ $tagihan->status_bayar == 'belum_bayar' ? 'selected' : '' }}>

                    Belum Bayar

                </option>

                <option
                    value="lunas"
                    {{ $tagihan->status_bayar == 'lunas' ? 'selected' : '' }}>

                    Lunas

                </option>

            </select>

        </div>

        <a href="{{ route('tagihan.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

        <button
            type="submit"
            class="btn btn-primary-custom">

            Update

        </button>

    </form>

</div>

@endsection