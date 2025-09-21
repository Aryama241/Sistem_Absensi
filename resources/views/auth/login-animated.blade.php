@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/login-animated.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="floating-elements"></div>
<div class="login-container">
    <div class="login-card">
        <div class="login-left">
            <div class="hospital-logo">
                <i class="fas fa-hospital-alt"></i>
            </div>
            <h2>Sistem Absensi</h2>
            <p>Rumah Sakit</p>
            <p>Kelola kehadiran karyawan dengan efisien dan akurat</p>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h3>Selamat Datang</h3>
                <p>Silakan login untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('login') }}" id="loginForm">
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

                <div class="form-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input id="password"
                               type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Password">
                        <i class="fas fa-eye" id="togglePassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999;"></i>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert" style="display: block;">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="remember-me">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        {{ __('Ingat Saya') }}
                    </label>
                </div>

                <button type="submit" class="btn-login" id="loginButton">
                    <span id="loginText">Login</span>
                    <span id="loginLoading" style="display: none;">
                        <span class="loading"></span> Memproses...
                    </span>
                </button>

                <div class="forgot-links">
                    <a href="{{ route('register') }}">
                        {{ __('Daftar Admin Baru') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const loginButton = document.getElementById('loginButton');
    const loginText = document.getElementById('loginText');
    const loginLoading = document.getElementById('loginLoading');

    loginText.style.display = 'none';
    loginLoading.style.display = 'inline-block';
    loginButton.disabled = true;
});

// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);

    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});

// Add focus effects
const inputs = document.querySelectorAll('.form-control');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.style.transform = 'scale(1.02)';
        this.style.transition = 'transform 0.2s ease';
    });

    input.addEventListener('blur', function() {
        this.style.transform = 'scale(1)';
    });
});

// Add floating animation to elements
function createFloatingElements() {
    const colors = ['#667eea', '#764ba2', '#f093fb', '#f5576c'];
    const container = document.querySelector('.floating-elements');

    for (let i = 0; i < 5; i++) {
        const element = document.createElement('div');
        element.style.cssText = `
            position: absolute;
            width: ${Math.random() * 100 + 50}px;
            height: ${Math.random() * 100 + 50}px;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            opacity: 0.1;
            border-radius: 50%;
            top: ${Math.random() * 100}%;
            left: ${Math.random() * 100}%;
            animation: floatUp ${Math.random() * 10 + 10}s ease-in-out infinite;
            animation-delay: ${Math.random() * 5}s;
        `;
        container.appendChild(element);
    }
}

createFloatingElements();
</script>
@endsection
