@extends('layouts.app')

@section('content')

<div class="page-header">


<div class="page-header-left">
    <h1 class="page-title">Kelola User</h1>
    <p class="page-subtitle">
        Manajemen akun administrator dan staff
    </p>
</div>

<div class="header-actions">

    <input
        type="text"
        id="searchUser"
        class="search-input"
        placeholder="Cari user...">

    <a href="{{ route('user.create') }}"
       class="btn-success-custom">

        <i class="bi bi-plus-circle"></i>
        Tambah User

    </a>

</div>


</div>

<div class="table-card">

<table class="table table-hover align-middle" id="userTable">

    <thead>
        <tr>
            <th width="60">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th width="150">Role</th>
            <th width="120">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($users as $item)

        <tr>

            <td>
                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
            </td>

            <td>{{ $item->nama }}</td>

            <td>{{ $item->email }}</td>

            <td>

                @if($item->role == 'administrator')

                    <span class="role-admin">
                        Administrator
                    </span>

                @else

                    <span class="role-staff">
                        Staff
                    </span>

                @endif

            </td>

            <td>

                <div class="action-btns">

                    <a href="{{ route('user.edit',$item->id) }}"
                       class="btn-action edit">

                        <i class="bi bi-pencil-square"></i>

                    </a>

                    <form action="{{ route('user.destroy',$item->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('Hapus user ini?')"
                            class="btn-action delete">

                            <i class="bi bi-trash"></i>

                        </button>

                    </form>

                </div>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="5" class="empty-data">
                Data user belum tersedia
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

<<div class="pagination-wrapper">
    {{ $users->links() }}
</div>

</div>

<script>
document.getElementById('searchUser')
.addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    document.querySelectorAll('#userTable tbody tr')
    .forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});
</script>

@endsection
