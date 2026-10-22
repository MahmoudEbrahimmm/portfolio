<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="fw-bold text-white mb-1">تسجيل الدخول</h4>
        <p class="text-dim small mb-0">مرحباً بك، سجّل دخولك للوصول للوحة التحكم وإدارة البورتفوليو</p>
    </div>

    <!-- Session Status & Alerts -->
    @if (session('status'))
        <div class="alert alert-info alert-dismissible fade show border-0 mb-4" style="background: rgba(24, 146, 234, 0.2); color: #56b6fc; border-radius: 12px;">
            <i class="fas fa-info-circle me-1"></i> {{ session('status') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" style="background: rgba(220, 53, 69, 0.2); color: #f87171; border-radius: 12px;">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 mb-4 small" style="background: rgba(220, 53, 69, 0.2); color: #f87171; border-radius: 12px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="admin@example.com" required autofocus autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label mb-0">كلمة المرور</label>
                @if (Route::has('password.request'))
                    <a class="auth-link small" href="{{ route('password.request') }}" style="font-size: 0.8rem;">
                        نسيت كلمة المرور؟
                    </a>
                @endif
            </div>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required autocomplete="current-password">
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                       style="background-color: rgba(7, 21, 39, 0.85); border-color: rgba(24, 146, 234, 0.3);">
                <label class="form-check-label text-dim small" for="remember">
                    تذكرني على هذا الجهاز
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-auth-primary mb-3" id="loginBtn">
            <i class="fas fa-sign-in-alt me-2"></i> تسجيل الدخول
        </button>

        <!-- Register Link -->
        <div class="text-center mt-3 pt-3 border-top" style="border-color: rgba(24, 146, 234, 0.15) !important;">
            <span class="text-dim small">ليس لديك حساب بعد؟</span>
            <a href="{{ route('register') }}" class="auth-link ms-1">
                إنشاء حساب جديد
            </a>
        </div>
    </form>
</x-guest-layout>
