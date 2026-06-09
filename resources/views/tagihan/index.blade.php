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

    @if(Auth::user()->role == 'administrator')

    <a href="{{ route('tagihan.create') }}"
       class="btn btn-primary-custom">

        <i class="bi bi-plus-circle"></i>
        Tambah Tagihan

    </a>

    @endif

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

@endif

<div class="table-card">

    <!-- SEARCH -->

    <div class="row mb-4">

        <div class="col-md-4">

            <input
                type="text"
                id="searchInput"
                class="form-control"
                placeholder="Cari pelanggan...">

        </div>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle"
               id="tagihanTable">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Jumlah Tagihan</th>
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
                        {{ $item->pelanggan->nama_pelanggan ?? '-' }}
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

                        <!-- EDIT -->

                        <a href="{{ route('tagihan.edit',$item->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <!-- DELETE ADMIN ONLY -->

                        @if(Auth::user()->role == 'administrator')

                        <form action="{{ route('tagihan.destroy',$item->id) }}"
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

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8"
                        class="text-center py-4">

                        Belum ada data tagihan

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $tagihan->links() }}

    </div>

</div>

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function(){

    const searchInput =
        document.getElementById('searchInput');

    const table =
        document.getElementById('tagihanTable');

    searchInput.addEventListener('keyup', function(){

        const keyword =
            this.value.toLowerCase();

        const rows =
            table.querySelectorAll('tbody tr');

        rows.forEach(row => {

            const text =
                row.textContent.toLowerCase();

            row.style.display =
                text.includes(keyword)
                ? ''
                : 'none';

        });

    });

});

</script>

@endpush