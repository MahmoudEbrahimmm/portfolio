@extends('layouts.dashboard')

@section('title', 'إضافة مهارة جديدة | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">إضافة مهارة جديدة</h3>
            <p class="text-muted small mb-0">أضف تقنية أو أداة برمجية جديدة لعرضها في سكشن المهارات بالبورتفوليو</p>
        </div>
        <a href="{{ route('dashboard.tools.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-right me-1"></i> العودة للمهارات
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card shadow-sm border-0">
                <div class="card-header py-3 d-flex align-items-center">
                    <i class="fas fa-layer-group text-success me-2"></i>
                    <span class="fw-bold text-white">بيانات المهارة البرمجية</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('dashboard.tools.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label text-white small fw-bold">
                                اسم المهارة أو التقنية <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(7, 21, 39, 0.85); border-color: rgba(24, 146, 234, 0.25); color: #1892EA;">
                                    <i class="fas fa-code"></i>
                                </span>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="مثال: Laravel 11, Docker, Redis, RESTful API, PostgreSQL"
                                       required autofocus>
                            </div>
                            <small class="text-muted mt-1 d-block">ستظهر هذه المهارة ضمن سكشن المهارات التقنية في الصفحة الرئيسية للبورتفوليو.</small>
                            @error('name')
                                <div class="invalid-feedback d-block mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: rgba(24, 146, 234, 0.15) !important;">
                            <a href="{{ route('dashboard.tools.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-check me-1"></i> حفظ وإضافة المهارة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
