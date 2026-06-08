@extends('layouts.app')

@section('content')

<div class="content-area">

    <div class="page-title">
        TAMBAH USER
    </div>

    <div class="form-card">

        <form action="{{ route('user.store') }}"
              method="POST">

            @csrf

            <div class="mb-4">
                <label class="form-label">
                    Nama Lengkap
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Role
                </label>

                <select name="role"
                        class="form-select"
                        required>

                    <option value="administrator">
                        Administrator
                    </option>

                    <option value="staff">
                        Staff
                    </option>

                </select>
            </div>

            <div class="button-group">

                <button type="submit"
                        class="btn-save">
                    Simpan
                </button>

                <a href="{{ route('user.index') }}"
                   class="btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection