@extends('layouts.app')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="page-title">Data Pelanggan</h2>
        <p class="page-subtitle mb-0">
            Kelola seluruh data pelanggan ISP.
        </p>
    </div>

    <a href="{{ route('pelanggan.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>
        Tambah Pelanggan

    </a>

</div>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card shadow-sm border-0">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>No Telepon</th>
                        <th>Paket</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($pelanggan as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->nama_pelanggan }}
                        </td>

                        <td>
                            {{ $item->nomor_telepon }}
                        </td>

                        <td>
                            {{ $item->paket_internet }}
                        </td>

                        <td>
                            Rp {{ number_format($item->harga_paket,0,',','.') }}
                        </td>

                        <td>

                            @if($item->status_pelanggan == 'aktif')

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            @elseif($item->status_pelanggan == 'suspend')

                                <span class="badge bg-warning">
                                    Suspend
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Putus
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('pelanggan.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form
                                action="{{ route('pelanggan.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center">

                            Belum ada data pelanggan

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $pelanggan->links() }}

        </div>

    </div>

</div>

@endsection