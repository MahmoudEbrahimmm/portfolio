@extends('layouts.dashboard')

@section('title', 'تفاصيل الحساب: ' . $item->name . ' | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">تفاصيل حساب المستخدم</h3>
            <p class="text-muted small mb-0">عرض كافة البيانات والمعلومات المسجلة للمستخدم <strong class="text-primary">{{ $item->name }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="fas fa-arrow-right me-1"></i> العودة للمستخدمين
            </a>
            <a href="{{ route('dashboard.users.edit', $item->id) }}" class="btn btn-success btn-sm rounded-pill px-3">
                <i class="fas fa-edit me-1"></i> تعديل الحساب
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center text-white fw-bold">
                        <i class="fas fa-id-card text-info me-2"></i>
                        <span>بطاقة تعريف المستخدم</span>
                    </div>
                    @if ($item->role == 'admin')
                        <span class="badge rounded-pill" style="background: rgba(24, 146, 234, 0.2); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.4);">
                            <i class="fas fa-shield-halved me-1"></i> مدير (Admin)
                        </span>
                    @elseif($item->role == 'staff')
                        <span class="badge rounded-pill" style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.4);">
                            <i class="fas fa-user-tie me-1"></i> موظف (Staff)
                        </span>
                    @else
                        <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.1); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.15);">
                            مستخدم (User)
                        </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4 pb-4 border-bottom" style="border-color: rgba(24, 146, 234, 0.15) !important;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3"
                             style="width: 64px; height: 64px; background: rgba(24, 146, 234, 0.25); border: 2px solid #1892EA; font-size: 1.5rem;">
                            {{ mb_substr($item->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="fw-bold text-white mb-1">{{ $item->name }}</h4>
                            <div class="text-primary small mb-1">{{ $item->email }}</div>
                            <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6;">
                                المعرف الرقمي: #{{ $item->id }}
                            </span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                                <div class="text-muted small mb-1"><i class="fas fa-phone text-primary me-1"></i> رقم الهاتف</div>
                                <div class="fw-bold text-white fs-6" dir="ltr">{{ $item->phone ?: 'غير مسجل' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                                <div class="text-muted small mb-1"><i class="fas fa-id-badge text-primary me-1"></i> الرقم القومي</div>
                                <div class="fw-bold text-white fs-6" dir="ltr">{{ $item->national ?: 'غير مسجل' }}</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                                <div class="text-muted small mb-1"><i class="fas fa-location-dot text-primary me-1"></i> العنوان ومحل الإقامة</div>
                                <div class="text-white fs-6">{{ $item->address ?: 'غير محدد' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                                <div class="text-muted small mb-1"><i class="fas fa-calendar-plus text-primary me-1"></i> تاريخ إنشاء الحساب</div>
                                <div class="text-white small">{{ $item->created_at ? $item->created_at->format('Y-m-d H:i') : '—' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                                <div class="text-muted small mb-1"><i class="fas fa-calendar-check text-primary me-1"></i> آخر تحديث للبيانات</div>
                                <div class="text-white small">{{ $item->updated_at ? $item->updated_at->format('Y-m-d H:i') : '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer py-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-right me-1"></i> العودة
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.users.edit', $item->id) }}" class="btn btn-success btn-sm rounded-pill px-3">
                            <i class="fas fa-edit me-1"></i> تعديل
                        </a>
                        @if(auth()->id() != $item->id)
                            <form action="{{ route('dashboard.users.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirmDelete(event, this, 'حذف المستخدم؟', 'هل أنت متأكد من حذف حساب {{ $item->name }}؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">
                                    <i class="fas fa-trash me-1"></i> حذف
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
