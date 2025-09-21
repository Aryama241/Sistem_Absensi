@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/login-custom.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="login-container">
    <div class="login-card">
        <div class="login-left">
            <div class="hospital-logo">
                <i class="fas fa-hospital-alt"></i>
            </div>
            <h2>Sistem Absensi</h2>
            <p>Rumah Sakit</p>
            <p>Atur Ulang Password</p>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h3>Atur Ulang Password</h3>
                <p>Buat password baru untuk akun Anda</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input id="email"
                               type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               name="email"
                               value="{{ $email ?? old('email') }}"
                               required
                               autocomplete="email"
                               autofocus
                               placeholder="Email Address">
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert" style="display: block;">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input id="password"
                               type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password"
                               required
                               autocomplete="new-password"
                               placeholder="Password Baru">
                        <i class="fas fa-eye" id="togglePassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999;"></i>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert" style="display: block;">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input id="password-confirm"
                               type="password"
                               class="form-control"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="Konfirmasi Password Baru">
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Atur Ulang Password
                </button>

                <div class="forgot-links">
                    <a href="{{ route('login') }}">
                        Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);

    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>
@endsection
