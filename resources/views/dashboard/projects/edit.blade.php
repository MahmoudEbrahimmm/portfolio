@extends('layouts.dashboard')

@section('title', 'تعديل مشروع: ' . $project->name . ' | لوحة التحكم')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1 text-white">تعديل المشروع</h3>
                    <p class="text-muted small mb-0">تحديث بيانات وصورة: <strong class="text-primary">{{ $project->name }}</strong></p>
                </div>
                <a href="{{ route('dashboard.projects.index') }}" class="btn btn-outline-secondary rounded-pill px-3 btn-sm">
                    <i class="fas fa-arrow-right me-1"></i> العودة للمشاريع
                </a>
            </div>

            <!-- Form Card -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    @php
                        $currentImage = '';
                        if (!empty($project->image)) {
                            if (str_starts_with($project->image, 'http')) {
                                $currentImage = $project->image;
                            } elseif (file_exists(public_path($project->image))) {
                                $currentImage = asset($project->image);
                            } elseif (file_exists(public_path('storage/' . $project->image))) {
                                $currentImage = asset('storage/' . $project->image);
                            } else {
                                $currentImage = asset($project->image);
                            }
                        } else {
                            $currentImage = asset('front/images/porto.jpg');
                        }
                    @endphp

                    <!-- Current Image Showcase -->
                    <div class="mb-4 p-3 rounded-3 d-flex align-items-center gap-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.2);">
                        <img src="{{ $currentImage }}"
                             alt="{{ $project->name }}"
                             class="rounded border shadow-sm"
                             style="width: 80px; height: 80px; object-fit: cover; border-color: rgba(24, 146, 234, 0.25) !important;">
                        <div>
                            <div class="small fw-bold text-white">الصورة الحالية للمشروع</div>
                            <div class="text-muted small">إذا كنت ترغب بالاحتفاظ بها، اترك حقل الصورة الجديد فارغاً.</div>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" id="projectEditForm">
                        @csrf
                        @method('PUT')

                        <!-- Project Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                اسم المشروع <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $project->name) }}"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   placeholder="ادخل اسم المشروع"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Project Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">
                                وصف المشروع والتفاصيل التقنية <span class="text-danger">*</span>
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="5"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="وصف المشروع..."
                                      required>{{ old('description', $project->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Project Link -->
                        <div class="mb-4">
                            <label for="link" class="form-label fw-bold">
                                رابط المشروع أو المستودع (GitHub / Live Demo) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(7, 21, 39, 0.85); border-color: rgba(24, 146, 234, 0.25); color: #1892EA;">
                                    <i class="fas fa-link"></i>
                                </span>
                                <input type="url"
                                       id="link"
                                       name="link"
                                       value="{{ old('link', $project->link) }}"
                                       class="form-control @error('link') is-invalid @enderror"
                                       placeholder="https://github.com/..."
                                       required>
                                @error('link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Change Image (Optional) -->
                        <div class="mb-4">
                            <label for="projectImageInput" class="form-label text-white fw-bold">
                                تغيير صورة المشروع (اختياري)
                            </label>
                            <div class="p-4 border border-2 border-dashed rounded-3 text-center"
                                 style="background: rgba(7, 21, 39, 0.6); border-color: rgba(24, 146, 234, 0.3) !important;">
                                <input type="file"
                                       id="projectImageInput"
                                       name="image"
                                       accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror"
                                       onchange="previewProjectImage(this)">
                                <div class="form-text mt-2 text-muted small">
                                    <i class="fas fa-magic text-primary me-1"></i>
                                    اختر صورة جديدة فقط إذا كنت ترغب بتغيير الصورة الحالية. تقبل الصور بأي حجم ويتم ضغطها وتخزينها في <code>public/uploads/photo/</code>.
                                </div>
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <!-- Image Preview Container -->
                                <div id="previewContainer" class="mt-3 d-none">
                                    <div class="d-inline-block position-relative border rounded-3 p-2 shadow-sm"
                                         style="background: rgba(11, 37, 69, 0.8); border-color: rgba(24, 146, 234, 0.4) !important;">
                                        <div class="small fw-bold text-success mb-1">معاينة الصورة الجديدة:</div>
                                        <img id="imagePreview" src="#" alt="Preview" class="rounded-2" style="max-height: 200px; max-width: 100%; object-fit: contain;">
                                        <div id="fileMeta" class="badge mt-2 d-block py-1 text-white" style="background: rgba(24, 146, 234, 0.3); border: 1px solid #1892EA;"></div>
                                    </div>
                                </div>

                                <!-- Non-blocking Info Alert -->
                                <div id="sizeInfoAlert" class="alert alert-info mt-3 d-none mb-0 small text-start border-0"
                                     style="background: rgba(24, 146, 234, 0.15); color: #56b6fc; border-radius: 10px;">
                                    <span id="sizeInfoText"></span>
                                    <div class="progress mt-2" style="height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px;">
                                        <div id="compressBar" class="progress-bar" style="width: 0%; background: linear-gradient(90deg, #1892EA, #10b981); transition: width 0.05s;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top" style="border-color: rgba(24, 146, 234, 0.15) !important;">
                            <a href="{{ route('dashboard.projects.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm" id="submitBtn">
                                <i class="fas fa-save me-1"></i> حفظ وتحديث المشروع
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Client-side Image Compression + Preview + Submit Guard -->
    <script>
        let compressedBlob = null;
        const MAX_WIDTH   = 1920;
        const MAX_HEIGHT  = 1080;
        const QUALITY     = 0.82;
        const TARGET_TYPE = 'image/jpeg';

        function compressImage(file, callback) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    let w = img.width, h = img.height;
                    if (w > MAX_WIDTH)  { h = Math.round(h * MAX_WIDTH / w);  w = MAX_WIDTH; }
                    if (h > MAX_HEIGHT) { w = Math.round(w * MAX_HEIGHT / h); h = MAX_HEIGHT; }
                    const canvas = document.createElement('canvas');
                    canvas.width = w; canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    canvas.toBlob(blob => callback(blob, w, h), TARGET_TYPE, QUALITY);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        function previewProjectImage(input) {
            const previewContainer = document.getElementById('previewContainer');
            const previewImg       = document.getElementById('imagePreview');
            const fileMeta         = document.getElementById('fileMeta');
            const sizeInfoAlert    = document.getElementById('sizeInfoAlert');
            const sizeInfoText     = document.getElementById('sizeInfoText');
            const compressBar      = document.getElementById('compressBar');
            compressedBlob = null;

            if (!input.files || !input.files[0]) {
                previewContainer.classList.add('d-none');
                sizeInfoAlert.classList.add('d-none');
                return;
            }

            const file = input.files[0];
            const origSizeMB = (file.size / 1048576).toFixed(2);
            sizeInfoText.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> جاري ضغط الصورة (${origSizeMB} MB)...`;
            sizeInfoAlert.classList.remove('d-none');
            compressBar.style.width = '0%';

            compressImage(file, function(blob, newW, newH) {
                compressedBlob = blob;
                const newSizeMB = (blob.size / 1048576).toFixed(2);
                const saving    = Math.round((1 - blob.size / file.size) * 100);
                previewImg.src  = URL.createObjectURL(blob);
                fileMeta.innerHTML = `<span style="color:#10b981;">✔ مضغوطة:</span> ${newSizeMB} MB &nbsp;|&nbsp; ${newW}×${newH}px &nbsp;|&nbsp; وُفِّر <strong>${saving}%</strong>`;
                previewContainer.classList.remove('d-none');
                let pct = 0;
                const iv = setInterval(() => { pct += 4; compressBar.style.width = Math.min(pct, 100) + '%'; if (pct >= 100) clearInterval(iv); }, 12);
                sizeInfoText.innerHTML = `<i class="fas fa-check-circle me-1"></i> من ${origSizeMB} MB إلى ${newSizeMB} MB (وُفِّر ${saving}%)`;
            });
        }

        document.getElementById('projectEditForm').addEventListener('submit', function(e) {
            if (!compressedBlob) return;
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> جاري الرفع...';
            const input    = document.getElementById('projectImageInput');
            const origName = input.files[0] ? input.files[0].name.replace(/\.[^.]+$/, '.jpg') : 'image.jpg';
            const file     = new File([compressedBlob], origName, { type: TARGET_TYPE });
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            this.submit();
        });
    </script>
@endsection
