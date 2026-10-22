@extends('layouts.dashboard')

@section('title', 'رسائل التواصل الواردة | لوحة التحكم')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-white">رسائل التواصل الواردة</h3>
            <p class="text-muted small mb-0">قائمة بجميع استفسارات ورسائل العملاء والزوار عبر البورتفوليو</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill" style="background: rgba(24, 146, 234, 0.15); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.3); font-size: 0.85rem; padding: 0.5rem 1rem;">
                <i class="fas fa-inbox me-1"></i> إجمالي الرسائل: {{ $contacts->total() }}
            </span>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold d-flex align-items-center text-white">
                <i class="fas fa-envelope-open-text text-warning me-2"></i>
                <span>صندوق الوارد (Inquiries)</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 22%;">المرسل</th>
                            <th style="width: 22%;">البريد الإلكتروني</th>
                            <th>محتوى الرسالة</th>
                            <th style="width: 15%;">تاريخ الإرسال</th>
                            <th style="width: 12%;" class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contacts as $contact)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-2 fw-bold"
                                             style="width: 38px; height: 38px; background: rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.4); font-size: 0.9rem;">
                                            {{ mb_substr($contact->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-white">{{ $contact->name }}</div>
                                            <small class="text-muted">زائر البورتفوليو</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="mailto:{{ $contact->email }}" class="text-primary text-decoration-none small">
                                        <i class="fas fa-paper-plane me-1"></i> {{ $contact->email }}
                                    </a>
                                </td>
                                <td>
                                    <div class="text-muted small text-truncate" style="max-width: 320px;" title="{{ $contact->description }}">
                                        {{ $contact->description }}
                                    </div>
                                    {{-- زر فتح المودال --}}
                                    <button type="button"
                                            class="btn btn-link p-0 text-info small text-decoration-none mt-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#msgModal{{ $contact->id }}">
                                        <i class="fas fa-eye me-1"></i> قراءة الرسالة كاملة
                                    </button>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">
                                        {{ $contact->created_at->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('dashboard.contacts.destroy', $contact->id) }}" method="POST"
                                          onsubmit="return confirmDelete(event, this, 'حذف الرسالة؟', 'هل أنت متأكد من حذف رسالة {{ $contact->name }}؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="حذف الرسالة">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block opacity-40"></i>
                                    <h5>لا توجد أي رسائل واردة حالياً</h5>
                                    <p class="small text-muted mb-0">عندما يقوم زوار البورتفوليو بإرسال استفسار عبر نموذج التواصل ستظهر هنا فوراً.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($contacts->hasPages())
            <div class="card-footer py-3 d-flex justify-content-center">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════════
         المودالات خارج الجدول تماماً لتفادي مشكلة overflow
         ══════════════════════════════════════════════════════ --}}
    @foreach ($contacts as $contact)
        <div class="modal fade"
             id="msgModal{{ $contact->id }}"
             tabindex="-1"
             aria-labelledby="msgModalLabel{{ $contact->id }}"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" style="
                    background: #0d1f3c;
                    border: 1px solid rgba(24, 146, 234, 0.35);
                    border-radius: 18px;
                    color: #fff;
                    box-shadow: 0 25px 60px rgba(0,0,0,0.6);
                ">
                    {{-- Header --}}
                    <div class="modal-header" style="border-bottom: 1px solid rgba(24, 146, 234, 0.2); padding: 1.25rem 1.5rem;">
                        <h5 class="modal-title fw-bold text-white d-flex align-items-center gap-2"
                            id="msgModalLabel{{ $contact->id }}">
                            <span style="
                                display:inline-flex; align-items:center; justify-content:center;
                                width:34px; height:34px; border-radius:10px;
                                background:rgba(245,158,11,0.15); border:1px solid rgba(245,158,11,0.4);
                                color:#f59e0b; font-size:1rem;
                            ">
                                <i class="fas fa-envelope-open"></i>
                            </span>
                            رسالة من: <span class="text-warning">{{ $contact->name }}</span>
                        </h5>
                        <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                        </button>
                    </div>

                    {{-- Body --}}
                    <div class="modal-body" style="padding: 1.5rem;">
                        {{-- معلومات المرسل --}}
                        <div class="mb-3 p-3 rounded-3" style="background: rgba(7,21,39,0.6); border: 1px solid rgba(24,146,234,0.15);">
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="small text-muted mb-1">
                                        <i class="fas fa-user me-1 text-primary"></i> الاسم
                                    </div>
                                    <div class="fw-semibold text-white">{{ $contact->name }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="small text-muted mb-1">
                                        <i class="fas fa-envelope me-1 text-primary"></i> البريد الإلكتروني
                                    </div>
                                    <a href="mailto:{{ $contact->email }}" class="text-primary fw-bold text-decoration-none small">
                                        {{ $contact->email }}
                                    </a>
                                </div>
                                <div class="col-12">
                                    <div class="small text-muted mb-1">
                                        <i class="fas fa-clock me-1 text-primary"></i> تاريخ الإرسال
                                    </div>
                                    <div class="text-white small">
                                        {{ $contact->created_at->format('Y-m-d H:i') }}
                                        <span class="text-muted ms-1">({{ $contact->created_at->diffForHumans() }})</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- نص الرسالة --}}
                        <div class="p-3 rounded-3" style="background: rgba(7,21,39,0.6); border: 1px solid rgba(24,146,234,0.15);">
                            <div class="small text-muted mb-2">
                                <i class="fas fa-comment-dots me-1 text-warning"></i> نص الرسالة:
                            </div>
                            <p class="mb-0 text-white" style="white-space: pre-line; line-height: 1.75; font-size: 0.95rem;">{{ $contact->description }}</p>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer" style="border-top: 1px solid rgba(24,146,234,0.2); padding: 1rem 1.5rem; gap: 0.5rem;">
                        <a href="mailto:{{ $contact->email }}?subject=الرد بخصوص استفسارك على البورتفوليو"
                           class="btn btn-primary btn-sm rounded-pill px-4">
                            <i class="fas fa-reply me-1"></i> الرد عبر الإيميل
                        </a>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm rounded-pill px-4"
                                data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> إغلاق
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection

