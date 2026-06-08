@extends('layouts.app')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="page-title">
            Data Tagihan
        </h2>

        <p class="page-subtitle mb-0">
            Kelola seluruh tagihan pelanggan ISP.
        </p>

    </div>

    <a href="{{ route('tagihan.create') }}"
       class="btn btn-primary-custom">

        <i class="bi bi-plus-circle"></i>
        Tambah Tagihan

    </a>

</div>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="table-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Jumlah</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($tagihan as $item)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->pelanggan->nama_pelanggan }}
                    </td>

                    <td>
                        {{ $item->bulan }}
                    </td>

                    <td>
                        {{ $item->tahun }}
                    </td>

                    <td>

                        Rp {{ number_format($item->jumlah_tagihan,0,',','.') }}

                    </td>

                    <td>

                        {{ date('d-m-Y', strtotime($item->jatuh_tempo)) }}

                    </td>

                    <td>

                        @if($item->status_bayar == 'lunas')

                            <span class="badge bg-success">
                                Lunas
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Belum Bayar
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('tagihan.edit',$item->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <form
                            action="{{ route('tagihan.destroy',$item->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus tagihan ini?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">

                        Belum ada data tagihan

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">

        {{ $tagihan->links() }}

    </div>

</div>

@endsection