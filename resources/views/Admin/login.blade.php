@extends('layout.auth')

@section('title', 'Admin Login | Anuj Films')

@section('content')
<div class="auth-shell">
    <!-- Left Brand Showcase -->
    <div class="auth-brand">
        <div>
            <div class="brand-badge">
                <i class="bi bi-camera-reels-fill"></i>
                <span>Owner • Manager • Crew</span>
            </div>

            <a href="{{ route('home') }}" class="brand-title">Anuj Films</a>
            <div class="brand-line"></div>

            <p class="brand-desc">
                Welcome back to the studio control room. Manage shoot dates, online &amp; offline bookings, and UPI/Cash payments from one place.
            </p>

            <ul class="brand-features">
                <li>
                    <span class="feat-icon"><i class="bi bi-calendar2-check"></i></span>
                    <span>Live Shoot Availability &amp; Clash Lock</span>
                </li>
                <li>
                    <span class="feat-icon"><i class="bi bi-shop"></i></span>
                    <span>Online &amp; Walk-in Offline Bookings</span>
                </li>
                <li>
                    <span class="feat-icon"><i class="bi bi-qr-code-scan"></i></span>
                    <span>Direct UPI &amp; Cash Advance Tracking</span>
                </li>
            </ul>
        </div>

        <a href="{{ route('home') }}" class="back-site-btn">
            <i class="bi bi-arrow-left"></i> Back to Website
        </a>
    </div>

    <!-- Right Login Form -->
    <div class="auth-panel">
        <h2 class="panel-title">Studio Portal Login</h2>
        <p class="panel-subtitle">Sign in using your registered Email or Phone Number (Active accounts only).</p>

        @if (session('success'))
            <div class="studio-alert studio-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="studio-alert studio-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="studio-alert studio-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <label class="field-label" for="loginIdentifier">Email or Phone Number</label>
            <div class="input-wrap">
                <i class="bi bi-person-badge input-icon"></i>
                <input type="text"
                       id="loginIdentifier"
                       name="login"
                       value="{{ old('login', old('email')) }}"
                       class="form-control-studio"
                       placeholder="Email or 10-digit Phone"
                       required
                       autofocus>
            </div>

            <label class="field-label" for="password">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock input-icon"></i>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control-studio"
                       placeholder="Enter your password"
                       required>
                <i class="bi bi-eye-slash toggle-password" id="togglePassword" title="Show / Hide Password"></i>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 mt-1" style="font-size: 13.5px;">
                <label class="text-light d-flex align-items-center gap-2 mb-0" style="cursor:pointer;">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Keep me signed in</span>
                </label>
                <a href="{{ route('booking.create') }}" style="color: #00bfe7; text-decoration: none; font-weight: 600;">
                    View Booking Calendar →
                </a>
            </div>

            <button type="submit" class="btn-studio">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login to Dashboard
            </button>

            @if (!empty($canRegister))
                <div class="auth-footer-link">
                    First-time setup?
                    <a href="{{ route('admin.register') }}">Create Admin Account</a>
                </div>
            @endif
        </form>
    </div>
</div>

<script>
    const passwordField = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    if (togglePassword && passwordField) {
        togglePassword.addEventListener('click', function () {
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                this.classList.remove('bi-eye-slash');
                this.classList.add('bi-eye');
            } else {
                passwordField.type = 'password';
                this.classList.remove('bi-eye');
                this.classList.add('bi-eye-slash');
            }
        });
    }
</script>
@endsection
