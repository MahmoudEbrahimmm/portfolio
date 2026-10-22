<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="fw-bold text-white mb-1">إنشاء حساب جديد</h4>
        <p class="text-dim small mb-0">أدخل بياناتك لإنشاء حسابك والانضمام للمنصة</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 mb-4 small" style="background: rgba(220, 53, 69, 0.2); color: #f87171; border-radius: 12px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" id="registerForm">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">الاسم الكامل</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="مثال: محمود إبراهيم" required autofocus autocomplete="name">
            </div>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="user@example.com" required autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="لا تقل عن 8 أحرف" required autocomplete="new-password">
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control @error('password_confirmation') is-invalid @enderror"
                       placeholder="أعد إدخال كلمة المرور" required autocomplete="new-password">
            </div>
            @error('password_confirmation')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-auth-primary mb-3" id="registerBtn">
            <i class="fas fa-user-plus me-2"></i> إنشاء الحساب
        </button>

        <!-- Login Link -->
        <div class="text-center mt-3 pt-3 border-top" style="border-color: rgba(24, 146, 234, 0.15) !important;">
            <span class="text-dim small">لديك حساب بالفعل؟</span>
            <a href="{{ route('login') }}" class="auth-link ms-1">
                تسجيل الدخول
            </a>
        </div>
    </form>
</x-guest-layout>
