@extends('layouts.dashboard')

@section('title', 'تعديل بيانات المستخدم: ' . $user->name . ' | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">تعديل بيانات المستخدم</h3>
            <p class="text-muted small mb-0">تحديث بيانات وصلاحيات الحساب: <strong class="text-primary">{{ $user->name }}</strong></p>
        </div>
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-right me-1"></i> العودة للمستخدمين
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-11">
            <div class="card shadow-sm border-0">
                <div class="card-header py-3 d-flex align-items-center">
                    <i class="fas fa-user-pen text-success me-2"></i>
                    <span class="fw-bold text-white">تعديل بيانات: {{ $user->name }}</span>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('dashboard.users.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror" required dir="ltr">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Role -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">الصلاحية والدور <span class="text-danger">*</span></label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>مستخدم (User)</option>
                                    <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>موظف (Staff)</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير بصلاحيات كاملة (Admin)</option>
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
                                <input type="text" name="national" value="{{ old('national', $user->national) }}"
                                       class="form-control @error('national') is-invalid @enderror"
                                       maxlength="14" dir="ltr">
                                @error('national')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label text-white small fw-bold">العنوان</label>
                                <input type="text" name="address" value="{{ old('address', $user->address) }}"
                                       class="form-control @error('address') is-invalid @enderror">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="p-3 mb-4 rounded-3" style="background: rgba(7, 21, 39, 0.5); border: 1px dashed rgba(24, 146, 234, 0.3);">
                            <div class="small fw-bold text-white mb-2">
                                <i class="fas fa-key text-warning me-1"></i> تغيير كلمة المرور (اترك الحقول فارغة إذا كنت لا تريد التغيير)
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">كلمة المرور الجديدة</label>
                                    <input type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="كلمة مرور جديدة (اختياري)">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">تأكيد كلمة المرور</label>
                                    <input type="password" name="password_confirmation"
                                           class="form-control"
                                           placeholder="أعد إدخال كلمة المرور">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top" style="border-color: rgba(24, 146, 234, 0.15) !important;">
                            <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-sync-alt me-1"></i> حفظ التحديثات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
