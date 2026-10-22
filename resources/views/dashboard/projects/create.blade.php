@extends('layouts.dashboard')

@section('title', 'إضافة مشروع جديد | لوحة التحكم')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1 text-white">إضافة مشروع جديد</h3>
                    <p class="text-muted small mb-0">أدخل تفاصيل المشروع وصورة الواجهة ليظهر فوراً في البورتفوليو</p>
                </div>
                <a href="{{ route('dashboard.projects.index') }}" class="btn btn-outline-secondary rounded-pill px-3 btn-sm">
                    <i class="fas fa-arrow-right me-1"></i> العودة للمشاريع
                </a>
            </div>

            <!-- Form Card -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('dashboard.projects.store') }}" method="POST" enctype="multipart/form-data" id="projectCreateForm">
                        @csrf

                        <!-- Project Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label text-white fw-bold">
                                اسم المشروع <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   placeholder="مثال: نظام إدارة المبيعات والمخازن (ERP SaaS)"
                                   required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Project Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label text-white fw-bold">
                                وصف المشروع والتفاصيل التقنية <span class="text-danger">*</span>
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="5"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="اشرح معمارية المشروع، التقنيات المستخدمة (Laravel, REST API, MySQL)، وأهم المميزات..."
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Project Link -->
                        <div class="mb-4">
                            <label for="link" class="form-label text-white fw-bold">
                                رابط المشروع أو المستودع (GitHub / Live Demo) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(7, 21, 39, 0.85); border-color: rgba(24, 146, 234, 0.25); color: #1892EA;">
                                    <i class="fas fa-link"></i>
                                </span>
                                <input type="url"
                                       id="link"
                                       name="link"
                                       value="{{ old('link') }}"
                                       class="form-control @error('link') is-invalid @enderror"
                                       placeholder="https://github.com/MahmoudEbrahimmm/project-name"
                                       required>
                                @error('link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Project Image Upload -->
                        <div class="mb-4">
                            <label for="projectImageInput" class="form-label text-white fw-bold">
                                صورة المشروع (Screenshot) <span class="text-danger">*</span>
                            </label>
                            <div class="p-4 border border-2 border-dashed rounded-3 text-center" 
                                 style="background: rgba(7, 21, 39, 0.6); border-color: rgba(24, 146, 234, 0.3) !important;" id="dropZone">
                                <input type="file"
                                       id="projectImageInput"
                                       name="image"
                                       accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror"
                                       required
                                       onchange="previewProjectImage(this)">
                                <div class="form-text mt-2 text-muted small">
                                    <i class="fas fa-magic text-primary me-1"></i>
                                    الصيغ المدعومة: JPG, PNG, WEBP, SVG. <strong>تقبل الصور بأي حجم</strong>، حيث يقوم السيرفر بضغطها وتخزينها تلقائياً داخل <code>public/uploads/photo/</code> لأعلى كفاءة وسرعة.
                                </div>
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <!-- Image Preview Container -->
                                <div id="previewContainer" class="mt-3 d-none">
                                    <div class="d-inline-block position-relative border rounded-3 p-2 shadow-sm"
                                         style="background: rgba(11, 37, 69, 0.8); border-color: rgba(24, 146, 234, 0.4) !important;">
                                        <img id="imagePreview" src="#" alt="Preview" class="rounded-2" style="max-height: 220px; max-width: 100%; object-fit: contain;">
                                        <div id="fileMeta" class="badge mt-2 d-block py-1 text-white" style="background: rgba(24, 146, 234, 0.3); border: 1px solid #1892EA;"></div>
                                    </div>
                                </div>

                                <!-- Large Image Notice (Non-blocking) -->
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
                                <i class="fas fa-check-circle me-1"></i> حفظ وإضافة المشروع
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Client-side Image Compression + Preview + Submit Guard -->
    <script>
        // ── Globals ──────────────────────────────────────────────────────────
        let compressedBlob = null;   // stores the compressed image blob
        const MAX_WIDTH    = 1920;   // max image width (px)
        const MAX_HEIGHT   = 1080;   // max image height (px)
        const QUALITY      = 0.82;   // JPEG compression quality (0-1)
        const TARGET_TYPE  = 'image/jpeg';

        // ── Compress image using Canvas API ──────────────────────────────────
        function compressImage(file, callback) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    // Calculate new dimensions preserving aspect ratio
                    let w = img.width, h = img.height;
                    if (w > MAX_WIDTH)  { h = Math.round(h * MAX_WIDTH / w);  w = MAX_WIDTH; }
                    if (h > MAX_HEIGHT) { w = Math.round(w * MAX_HEIGHT / h); h = MAX_HEIGHT; }

                    const canvas = document.createElement('canvas');
                    canvas.width  = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);

                    canvas.toBlob(function(blob) {
                        callback(blob, w, h);
                    }, TARGET_TYPE, QUALITY);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        // ── Handle file selection ─────────────────────────────────────────────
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

            const file        = input.files[0];
            const origSizeMB  = (file.size / 1048576).toFixed(2);

            // Show compressing indicator
            sizeInfoText.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> جاري ضغط الصورة (${origSizeMB} MB)...`;
            sizeInfoAlert.classList.remove('d-none');
            compressBar.style.width = '0%';

            compressImage(file, function(blob, newW, newH) {
                compressedBlob = blob;
                const newSizeMB = (blob.size / 1048576).toFixed(2);
                const saving    = Math.round((1 - blob.size / file.size) * 100);

                // Update preview
                const url = URL.createObjectURL(blob);
                previewImg.src = url;
                fileMeta.innerHTML = `
                    <span style="color:#10b981;">✔ مضغوطة:</span> ${newSizeMB} MB
                    &nbsp;|&nbsp; ${newW}×${newH}px
                    &nbsp;|&nbsp; وُفِّر <strong>${saving}%</strong> من الحجم
                `;
                previewContainer.classList.remove('d-none');

                // Animate bar
                let pct = 0;
                const iv = setInterval(() => {
                    pct += 4;
                    compressBar.style.width = Math.min(pct, 100) + '%';
                    if (pct >= 100) clearInterval(iv);
                }, 12);

                sizeInfoText.innerHTML =
                    `<i class="fas fa-check-circle me-1"></i>` +
                    ` الصورة جاهزة للرفع — من ${origSizeMB} MB إلى ${newSizeMB} MB (وُفِّر ${saving}%)`;
            });
        }

        // ── Before submit: inject compressed blob into the form ───────────────
        document.getElementById('projectCreateForm').addEventListener('submit', function(e) {
            if (!compressedBlob) return; // no image or not yet compressed — let normal validation handle it

            e.preventDefault(); // stop default submit temporarily

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> جاري الرفع...';

            // Replace the file input with the compressed blob
            const input    = document.getElementById('projectImageInput');
            const origName = input.files[0] ? input.files[0].name.replace(/\.[^.]+$/, '.jpg') : 'image.jpg';
            const file     = new File([compressedBlob], origName, { type: TARGET_TYPE });

            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;

            // Now submit the form with the compressed file
            this.submit();
        });
    </script>
@endsection
