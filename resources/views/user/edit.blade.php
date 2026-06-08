@extends('layouts.app')

@section('content')

<div class="content-area">

<div class="page-title">
    EDIT USER
</div>

<div class="form-card">

    <form action="{{ route('user.update', $user->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="form-label">
                Nama Lengkap
            </label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ old('nama', $user->nama) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                Email
            </label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $user->email) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                Role
            </label>

            <select name="role"
                    class="form-select"
                    required>

                <option value="administrator"
                    {{ $user->role == 'administrator' ? 'selected' : '' }}>
                    Administrator
                </option>

                <option value="staff"
                    {{ $user->role == 'staff' ? 'selected' : '' }}>
                    Staff
                </option>

            </select>
        </div>

        <div class="button-group">

            <button type="submit"
                    class="btn-save">
                Update
            </button>

            <a href="{{ route('user.index') }}"
               class="btn-back">
                Kembali
            </a>

        </div>

    </form>

</div>
```

</div>

@endsection
