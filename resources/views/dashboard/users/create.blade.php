@extends('layouts.dashboard')

@section('title', 'إضافة مستخدم جديد | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">إضافة مستخدم / موظف جديد</h3>
            <p class="text-muted small mb-0">إنشاء حساب جديد وتعيين الصلاحيات للوحة التحكم</p>
        </div>
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-right me-1"></i> العودة للمستخدمين
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-11">
            <div class="card shadow-sm border-0">
                <div class="card-header py-3 d-flex align-items-center">
                    <i class="fas fa-user-plus text-primary me-2"></i>
                    <span class="fw-bold text-white">بيانات الحساب والصلاحيات</span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('dashboard.users.store') }}">
                        @csrf

                        <div class="row g-3 mb-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="مثال: محمود إبراهيم" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="admin@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="text" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="01004976135" required dir="ltr">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Role -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">الصلاحية والدور <span class="text-danger">*</span></label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>مستخدم (User)</option>
                                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>موظف (Staff)</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>مدير بصلاحيات كاملة (Admin)</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- National ID -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">الرقم القومي (14 رقم)</label>
                                <input type="text" name="national" value="{{ old('national') }}"
                                       class="form-control @error('national') is-invalid @enderror"
                                       maxlength="14" placeholder="اختياري" dir="ltr">
                                @error('national')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">العنوان</label>
                                <input type="text" name="address" value="{{ old('address') }}"
                                       class="form-control @error('address') is-invalid @enderror"
                                       placeholder="مثال: Mansoura, Egypt">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- Password -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">كلمة المرور <span class="text-danger">*</span></label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="لا تقل عن 8 أحرف" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password Confirmation -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation"
                                       class="form-control"
                                       placeholder="أعد إدخال كلمة المرور" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top" style="border-color: rgba(24, 146, 234, 0.15) !important;">
                            <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-check me-1"></i> حفظ وإضافة المستخدم
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
