@extends('layouts.dashboard')

@section('title', 'إدارة المشاريع | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">المشاريع المنجزة</h3>
            <p class="text-muted small mb-0">عرض وإدارة وتعديل كافة المشاريع المعروضة في البورتفوليو</p>
        </div>
        <div>
            <a href="{{ route('dashboard.projects.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm">
                <i class="fas fa-plus me-1"></i> إضافة مشروع جديد
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-list-check text-primary me-2"></i>
                قائمة المشاريع ({{ $projects->total() }})
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">الصورة</th>
                            <th>اسم المشروع</th>
                            <th>الوصف</th>
                            <th>الرابط</th>
                            <th>تاريخ الإضافة</th>
                            <th class="text-center" style="width: 140px;">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            @php
                                $projImage = '';
                                if (!empty($project->image)) {
                                    if (str_starts_with($project->image, 'http')) {
                                        $projImage = $project->image;
                                    } elseif (file_exists(public_path($project->image))) {
                                        $projImage = asset($project->image);
                                    } elseif (file_exists(public_path('storage/' . $project->image))) {
                                        $projImage = asset('storage/' . $project->image);
                                    } else {
                                        $projImage = asset($project->image);
                                    }
                                } else {
                                    $projImage = asset('front/images/porto.jpg');
                                }
                            @endphp
                            <tr>
                                <td>
                                    <img src="{{ $projImage }}"
                                         alt="{{ $project->name }}"
                                         class="rounded border shadow-sm"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-white">{{ $project->name }}</div>
                                    <small class="text-muted">#{{ $project->id }}</small>
                                </td>
                                <td>
                                    <div class="text-muted small text-truncate" style="max-width: 320px;">
                                        {{ $project->description }}
                                    </div>
                                </td>
                                <td>
                                    @if($project->link)
                                        <a href="{{ $project->link }}" target="_blank" class="small text-primary text-decoration-none">
                                            <i class="fas fa-external-link-alt me-1"></i> رابط مباشر
                                        </a>
                                    @else
                                        <span class="text-muted small">بدون رابط</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">
                                        {{ $project->created_at->format('Y-m-d') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('dashboard.projects.edit', $project->id) }}"
                                           class="btn btn-sm btn-outline-success rounded-pill px-2 me-1"
                                           title="تعديل المشروع">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('dashboard.projects.destroy', $project->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="confirmDelete(event, this, 'حذف المشروع نهائياً؟', 'سيتم حذف المشروع وصورته من السيرفر ولا يمكن التراجع.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="حذف المشروع">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>لا توجد مشاريع مضافة حتى الآن</h5>
                                    <p class="small">ابدأ بإضافة أول مشروع يظهر في البورتفوليو الخاص بك</p>
                                    <a href="{{ route('dashboard.projects.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-plus me-1"></i> إضافة مشروع
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($projects->hasPages())
            <div class="card-footer py-3 d-flex justify-content-center">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
@endsection
