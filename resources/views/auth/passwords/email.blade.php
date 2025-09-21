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
            <p>Reset Password</p>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h3>Reset Password</h3>
                <p>Masukkan email Anda untuk reset password</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="form-group">
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input id="email"
                               type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               name="email"
                               value="{{ old('email') }}"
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

                <button type="submit" class="btn-login">
                    Kirim Link Reset Password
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
@endsection
