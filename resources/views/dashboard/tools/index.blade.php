@extends('layouts.dashboard')

@section('title', 'إدارة المهارات والتقنيات | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">المهارات والتقنيات</h3>
            <p class="text-muted small mb-0">عرض وإدارة المهارات التقنية المعروضة في البورتفوليو</p>
        </div>
        <div>
            <a href="{{ route('dashboard.tools.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm">
                <i class="fas fa-plus me-1"></i> إضافة مهارة جديدة
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-layer-group text-primary me-2"></i>
                قائمة المهارات ({{ $tools->total() }})
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>اسم المهارة التقنية</th>
                            <th>تاريخ الإضافة</th>
                            <th class="text-center" style="width: 140px;">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tools as $tool)
                            <tr>
                                <td>
                                    <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">#{{ $tool->id }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-white d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>{{ $tool->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">
                                        {{ $tool->created_at->format('Y-m-d') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('dashboard.tools.edit', $tool->id) }}"
                                           class="btn btn-sm btn-outline-success rounded-pill px-2 me-1"
                                           title="تعديل المهارة">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('dashboard.tools.destroy', $tool->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="confirmDelete(event, this, 'حذف المهارة؟', 'هل أنت متأكد من حذف هذه المهارة من البورتفوليو؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="حذف المهارة">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-layer-group fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>لا توجد مهارات مضافة حتى الآن</h5>
                                    <p class="small">أضف مهاراتك مثل PHP, Laravel, MySQL, Docker...</p>
                                    <a href="{{ route('dashboard.tools.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-plus me-1"></i> إضافة مهارة
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($tools->hasPages())
            <div class="card-footer py-3 d-flex justify-content-center">
                {{ $tools->links() }}
            </div>
        @endif
    </div>
@endsection
