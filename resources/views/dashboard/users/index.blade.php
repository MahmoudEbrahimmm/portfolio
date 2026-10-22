@extends('layouts.dashboard')

@section('title', 'المستخدمين والأدمن | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">إدارة المستخدمين والأدمن</h3>
            <p class="text-muted small mb-0">إدارة حسابات المشرفين والموظفين وصلاحيات الوصول للوحة التحكم</p>
        </div>
        <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 d-inline-flex align-items-center">
            <i class="fas fa-user-plus me-2"></i> إضافة مستخدم جديد
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold d-flex align-items-center text-white">
                <i class="fas fa-users-gear text-info me-2"></i>
                <span>قائمة الحسابات المسجلة ({{ $users->total() }})</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>البريد الإلكتروني</th>
                            <th>رقم الهاتف</th>
                            <th>الصلاحية</th>
                            <th>تاريخ التسجيل</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-2 fw-bold"
                                             style="width: 38px; height: 38px; background: rgba(24, 146, 234, 0.2); border: 1px solid rgba(24, 146, 234, 0.4); font-size: 0.9rem;">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-white">
                                                {{ $user->name }}
                                                @if(auth()->id() == $user->id)
                                                    <span class="badge rounded-pill ms-1" style="background: rgba(24, 146, 234, 0.25); color: #1892EA; font-size: 10px;">أنت</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ $user->address ?: 'بدون عنوان' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $user->email }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small" dir="ltr">{{ $user->phone ?: '—' }}</span>
                                </td>
                                <td>
                                    @if ($user->role == 'admin')
                                        <span class="badge rounded-pill" style="background: rgba(24, 146, 234, 0.2); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.4);">
                                            <i class="fas fa-shield-halved me-1"></i> مدير (Admin)
                                        </span>
                                    @elseif($user->role == 'staff')
                                        <span class="badge rounded-pill" style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.4);">
                                            <i class="fas fa-user-tie me-1"></i> موظف (Staff)
                                        </span>
                                    @else
                                        <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.1); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.15);">
                                            مستخدم (User)
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">
                                        {{ $user->created_at ? $user->created_at->format('Y-m-d') : '—' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('dashboard.users.show', $user->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-2" title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('dashboard.users.edit', $user->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-2" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if(auth()->id() != $user->id)
                                            <form action="{{ route('dashboard.users.destroy', $user->id) }}" method="POST"
                                                  onsubmit="return confirmDelete(event, this, 'حذف المستخدم؟', 'هل أنت متأكد من حذف حساب {{ $user->name }}؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 disabled" title="لا يمكنك حذف حسابك الحالي" disabled>
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-users-slash fa-3x mb-3 d-block opacity-40"></i>
                                    لا يوجد مستخدمين مسجلين
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($users->hasPages())
            <div class="card-footer py-3 d-flex justify-content-center">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection