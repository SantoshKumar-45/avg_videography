@extends('layout.auth')

@section('title', 'Admin Register | Anuj Films')

@section('content')
<div class="auth-shell">
    <!-- Left Brand Showcase -->
    <div class="auth-brand">
        <div>
            <div class="brand-badge">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Studio Access Setup</span>
            </div>

            <a href="{{ route('home') }}" class="brand-title">Anuj Films</a>
            <div class="brand-line"></div>

            <p class="brand-desc">
                Set up a secure studio administrator account to manage shoot schedules, online inquiries, offline walk-ins, and client payments.
            </p>

            <ul class="brand-features">
                <li>
                    <span class="feat-icon"><i class="bi bi-shield-check"></i></span>
                    <span>Strong Password &amp; Protected Registration</span>
                </li>
                <li>
                    <span class="feat-icon"><i class="bi bi-people"></i></span>
                    <span>Only Authorized Admins Can Add Staff</span>
                </li>
                <li>
                    <span class="feat-icon"><i class="bi bi-camera-video"></i></span>
                    <span>Full Control Over Studio Bookings</span>
                </li>
            </ul>
        </div>

        <a href="{{ auth()->check() ? route('admin.dashboard') : route('home') }}" class="back-site-btn">
            <i class="bi bi-arrow-left"></i> {{ auth()->check() ? 'Back to Dashboard' : 'Back to Website' }}
        </a>
    </div>

    <!-- Right Register Form -->
    <div class="auth-panel">
        <h2 class="panel-title">
            {{ auth()->check() ? 'Add New Studio Admin' : 'Create First Admin Account' }}
        </h2>
        <p class="panel-subtitle">
            {{ auth()->check() ? 'Create credentials for another studio team member.' : 'Initial setup for Anuj Films studio dashboard.' }}
        </p>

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

        <form method="POST" action="{{ route('admin.register.submit') }}" onsubmit="return validateForm();">
            @csrf

            <label class="field-label" for="regName">Full Name</label>
            <div class="input-wrap">
                <i class="bi bi-person input-icon"></i>
                <input type="text"
                       id="regName"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control-studio"
                       placeholder="e.g. Anuj Kumar"
                       required
                       autofocus>
            </div>
            @error('name')
                <div class="invalid small mb-2" style="margin-top:-10px;">{{ $message }}</div>
            @enderror

            <label class="field-label" for="regEmail">Email Address</label>
            <div class="input-wrap">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email"
                       id="regEmail"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control-studio"
                       placeholder="admin@anujfilms.com"
                       required>
            </div>
            @error('email')
                <div class="invalid small mb-2" style="margin-top:-10px;">{{ $message }}</div>
            @enderror

            <div class="row g-2">
                <div class="col-md-6">
                    <label class="field-label" for="regPhone">Phone / WhatsApp</label>
                    <div class="input-wrap">
                        <i class="bi bi-telephone input-icon"></i>
                        <input type="tel"
                               id="regPhone"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="form-control-studio"
                               placeholder="10-digit Mobile No"
                               inputmode="numeric"
                               maxlength="10"
                               minlength="10"
                               pattern="[0-9]{10}"
                               title="Enter exactly 10 digits"
                               oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                               required>
                    </div>
                    @error('phone')
                        <div class="invalid small mb-2" style="margin-top:-10px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="field-label" for="regRole">Role / Designation</label>
                    <div class="input-wrap">
                        <i class="bi bi-award input-icon"></i>
                        <select id="regRole" name="role" class="form-control-studio" required>
                            @foreach ($roles as $roleOption)
                                <option value="{{ $roleOption }}"
                                    {{ old('role', !empty($isFirstSetup) ? 'Owner' : 'Videographer') === $roleOption ? 'selected' : '' }}>
                                    {{ $roleOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('role')
                        <div class="invalid small mb-2" style="margin-top:-10px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if (empty($isFirstSetup))
                <label class="field-label" for="regStatus">Account Status</label>
                <div class="input-wrap">
                    <i class="bi bi-toggle-on input-icon"></i>
                    <select id="regStatus" name="is_active" class="form-control-studio">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active (Can Login)</option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive (Blocked)</option>
                    </select>
                </div>
            @else
                <input type="hidden" name="is_active" value="1">
            @endif

            <label class="field-label" for="password">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock input-icon"></i>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control-studio"
                       placeholder="Min 8 chars, A-Z, a-z, 0-9, @$!%*#?&"
                       required>
                <i class="bi bi-eye-slash toggle-password" data-target="password" title="Show / Hide Password"></i>
            </div>
            <div class="strength-bar">
                <div class="strength-fill" id="strengthFill"></div>
            </div>
            <div id="passwordHelp" class="small mb-2"></div>
            @error('password')
                <div class="invalid small mb-2">{{ $message }}</div>
            @enderror

            <label class="field-label" for="confirm_password">Confirm Password</label>
            <div class="input-wrap">
                <i class="bi bi-shield-lock input-icon"></i>
                <input type="password"
                       id="confirm_password"
                       name="password_confirmation"
                       class="form-control-studio"
                       placeholder="Re-enter password"
                       required>
                <i class="bi bi-eye-slash toggle-password" data-target="confirm_password" title="Show / Hide Password"></i>
            </div>
            <div id="confirmHelp" class="small mb-3"></div>

            <button type="submit" class="btn-studio">
                <i class="bi bi-person-check-fill me-1"></i>
                {{ auth()->check() ? 'Create Staff Account' : 'Create Admin Account' }}
            </button>

            <div class="auth-footer-link">
                @auth
                    <a href="{{ route('admin.dashboard') }}">← Back to Dashboard</a>
                @else
                    Already have an account?
                    <a href="{{ route('admin.login') }}">Login here</a>
                @endauth
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            if (!target) return;
            if (target.type === 'password') {
                target.type = 'text';
                this.classList.remove('bi-eye-slash');
                this.classList.add('bi-eye');
            } else {
                target.type = 'password';
                this.classList.remove('bi-eye');
                this.classList.add('bi-eye-slash');
            }
        });
    });

    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const strengthFill = document.getElementById('strengthFill');

    password.addEventListener('keyup', validatePassword);
    confirmPassword.addEventListener('keyup', checkPasswordMatch);

    function validatePassword() {
        const value = password.value;
        const checks = [
            { ok: value.length >= 8, label: '8+ chars' },
            { ok: /[A-Z]/.test(value), label: 'Uppercase' },
            { ok: /[a-z]/.test(value), label: 'Lowercase' },
            { ok: /[0-9]/.test(value), label: 'Number' },
            { ok: /[@$!%*#?&]/.test(value), label: 'Special (@$!%*#?&)' }
        ];

        const passed = checks.filter(c => c.ok).length;
        const pct = value.length === 0 ? 0 : (passed / checks.length) * 100;
        strengthFill.style.width = pct + '%';
        strengthFill.style.backgroundColor = passed <= 2 ? '#ef4444' : (passed <= 4 ? '#f59e0b' : '#22c55e');

        const help = document.getElementById('passwordHelp');
        if (value.length === 0) {
            help.innerHTML = '';
        } else if (passed === checks.length) {
            help.innerHTML = '<span class="valid"><i class="bi bi-check-circle me-1"></i>Strong Password</span>';
        } else {
            const missing = checks.filter(c => !c.ok).map(c => c.label);
            help.innerHTML = '<span class="invalid">Missing: ' + missing.join(', ') + '</span>';
        }

        checkPasswordMatch();
    }

    function checkPasswordMatch() {
        const help = document.getElementById('confirmHelp');
        if (confirmPassword.value === '') {
            help.innerHTML = '';
            confirmPassword.setCustomValidity('');
            return;
        }
        if (password.value === confirmPassword.value) {
            help.innerHTML = '<span class="valid"><i class="bi bi-check-circle me-1"></i>Password Matched</span>';
            confirmPassword.setCustomValidity('');
        } else {
            help.innerHTML = '<span class="invalid"><i class="bi bi-x-circle me-1"></i>Password Not Matched</span>';
            confirmPassword.setCustomValidity('Password not matched');
        }
    }

    function validateForm() {
        const pass = password.value;
        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/;

        if (!regex.test(pass)) {
            alert('Password must contain at least 8 characters, uppercase, lowercase, number and special character (@$!%*#?&).');
            return false;
        }

        if (password.value !== confirmPassword.value) {
            alert('Password and Confirm Password do not match.');
            return false;
        }

        return true;
    }
</script>
@endsection
