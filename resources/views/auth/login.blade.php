<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Manajemen Pelanggan ISP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>

<body>

<div class="login-page">

    <div class="login-wrapper">

        <!-- LEFT SIDE -->
        <div class="login-left">

            <img
                src="{{ asset('assets/images/logo.png') }}"
                alt="Logo ISP"
                class="login-logo">

            <h2 class="login-heading">
                MANAJEMEN PELANGGAN ISP
            </h2>

            <p class="mt-3 text-center">
                Sistem Informasi Pengelolaan Pelanggan dan Tagihan Internet
            </p>

            <div class="login-footer-text">
                © 2026 OXYNET ISP All Rights Reserved
            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="login-right">

            <div class="login-card">

                <h1 class="login-title">
                    Login
                </h1>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    <!-- Email -->
                    <div class="mb-4">

                        <label class="login-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control login-input @error('email') is-invalid @enderror"
                            placeholder="Masukkan Email Anda"
                            required>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Password -->
                    <div class="mb-4">

                        <label class="login-label">
                            Password
                        </label>

                        <div class="position-relative">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control login-input @error('password') is-invalid @enderror"
                                placeholder="Masukkan Password"
                                required>

                            <button
                                type="button"
                                id="togglePassword"
                                class="btn position-absolute top-50 end-0 translate-middle-y me-2">

                                👁
                            </button>

                        </div>

                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Remember Me -->
                    <div class="form-check mb-4">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember">

                        <label
                            class="form-check-label"
                            for="remember">

                            Ingat Saya

                        </label>

                    </div>

                    <!-- Button Login -->
                    <button
                        type="submit"
                        class="btn-login">

                        Masuk Sekarang

                    </button>

                </form>

                <!-- Forgot Password -->
                <div class="text-center mt-4">

                    <a href="#" class="forgot-password">
                        Lupa Password?
                    </a>

                </div>

                <!-- Register -->
                <div class="register-link">

                    Tidak Memiliki Akun?

                    <a href="#">
                        Hubungi Administrator
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
document.getElementById('togglePassword')
.addEventListener('click', function(){

    let password = document.getElementById('password');

    if(password.type === 'password'){
        password.type = 'text';
    }else{
        password.type = 'password';
    }

});
</script>

</body>
</html>