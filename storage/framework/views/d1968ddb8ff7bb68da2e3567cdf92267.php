<?php $__env->startSection('title', 'لوحة التحكم والتحليلات | Mahmoud.dev'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Dashboard Header & Quick Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="fw-bold mb-0 text-white">لوحة التحكم والتحليلات</h3>
                <span class="badge rounded-pill" style="background: rgba(24, 146, 234, 0.2); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.4); font-size: 0.75rem;">
                    <i class="fas fa-bolt me-1"></i> أداء فائق
                </span>
            </div>
            <p class="text-muted small mb-0">نظرة شاملة ومتقدمة على إحصائيات البورتفوليو، المشاهدات، وأداء السيرفر</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?php echo e(route('home')); ?>" target="_blank" class="btn btn-outline-secondary btn-sm px-3 rounded-pill d-inline-flex align-items-center">
                <i class="fas fa-globe me-2"></i> استعراض الموقع
            </a>
            <a href="<?php echo e(route('dashboard.tools.create')); ?>" class="btn btn-outline-primary btn-sm px-3 rounded-pill d-inline-flex align-items-center">
                <i class="fas fa-plus me-2"></i> مهارة جديدة
            </a>
            <a href="<?php echo e(route('dashboard.projects.create')); ?>" class="btn btn-primary btn-sm px-3 rounded-pill d-inline-flex align-items-center">
                <i class="fas fa-plus me-2"></i> مشروع جديد
            </a>
        </div>
    </div>

    <!-- 4 Main KPI Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- Projects KPI -->
        <div class="col-xl-3 col-md-6">
            <div class="card kpi-card text-white h-100" style="background: linear-gradient(135deg, rgba(24, 146, 234, 0.35) 0%, rgba(11, 37, 69, 0.85) 100%);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">المشاريع المنجزة</div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e($stats['projects_count']); ?></h2>
                        <a href="<?php echo e(route('dashboard.projects.index')); ?>" class="text-primary text-decoration-none small fw-semibold">
                            إدارة المشاريع <i class="fas fa-arrow-left ms-1"></i>
                        </a>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(24, 146, 234, 0.25); border-color: rgba(24, 146, 234, 0.5);">
                        <i class="fas fa-laptop-code text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Skills / Tools KPI -->
        <div class="col-xl-3 col-md-6">
            <div class="card kpi-card text-white h-100" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.35) 0%, rgba(11, 37, 69, 0.85) 100%);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">المهارات والتقنيات</div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e($stats['tools_count']); ?></h2>
                        <a href="<?php echo e(route('dashboard.tools.index')); ?>" class="text-success text-decoration-none small fw-semibold">
                            إدارة المهارات <i class="fas fa-arrow-left ms-1"></i>
                        </a>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(16, 185, 129, 0.25); border-color: rgba(16, 185, 129, 0.5);">
                        <i class="fas fa-layer-group text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contacts KPI -->
        <div class="col-xl-3 col-md-6">
            <div class="card kpi-card text-white h-100" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.35) 0%, rgba(11, 37, 69, 0.85) 100%);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase d-flex align-items-center gap-2">
                            <span>رسائل التواصل</span>
                            <?php if($stats['unread_contacts'] > 0): ?>
                                <span class="badge bg-danger rounded-pill" style="font-size: 10px;"><?php echo e($stats['unread_contacts']); ?> جديدة</span>
                            <?php endif; ?>
                        </div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e($stats['contacts_count']); ?></h2>
                        <a href="<?php echo e(route('dashboard.contacts.index')); ?>" class="text-warning text-decoration-none small fw-semibold">
                            صندوق الوارد <i class="fas fa-arrow-left ms-1"></i>
                        </a>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(245, 158, 11, 0.25); border-color: rgba(245, 158, 11, 0.5);">
                        <i class="fas fa-envelope text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users KPI -->
        <div class="col-xl-3 col-md-6">
            <div class="card kpi-card text-white h-100" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.35) 0%, rgba(11, 37, 69, 0.85) 100%);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">المستخدمين والأدمن</div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e($stats['users_count']); ?></h2>
                        <a href="<?php echo e(route('dashboard.users.index')); ?>" class="text-info text-decoration-none small fw-semibold">
                            إدارة الحسابات <i class="fas fa-arrow-left ms-1"></i>
                        </a>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(139, 92, 246, 0.25); border-color: rgba(139, 92, 246, 0.5);">
                        <i class="fas fa-users-gear text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Visit Analytics Strip -->
    <div class="row g-3 mb-4">
        <!-- Total Visits -->
        <div class="col-xl-3 col-md-6">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(24, 146, 234, 0.2) 0%, rgba(11, 37, 69, 0.85) 100%); border: 1px solid rgba(24, 146, 234, 0.3) !important;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">إجمالي الزيارات</div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e(number_format($visitStats['total'])); ?></h2>
                        <span class="text-muted small">منذ بداية البورتفوليو</span>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(24, 146, 234, 0.2); border-color: rgba(24, 146, 234, 0.4);">
                        <i class="fas fa-eye text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Visits -->
        <div class="col-xl-3 col-md-6">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(11, 37, 69, 0.85) 100%); border: 1px solid rgba(16, 185, 129, 0.3) !important;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">زيارات اليوم</div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e($visitStats['today']); ?></h2>
                        <span class="text-success small"><i class="fas fa-circle me-1" style="font-size:8px"></i>مباشر</span>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(16, 185, 129, 0.2); border-color: rgba(16, 185, 129, 0.4);">
                        <i class="fas fa-calendar-day text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Month -->
        <div class="col-xl-3 col-md-6">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(11, 37, 69, 0.85) 100%); border: 1px solid rgba(245, 158, 11, 0.3) !important;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">زيارات الشهر</div>
                        <h2 class="fw-bold my-2 display-6 text-white"><?php echo e(number_format($visitStats['this_month'])); ?></h2>
                        <span class="text-muted small"><?php echo e(now()->translatedFormat('F Y')); ?></span>
                    </div>
                    <div class="kpi-icon-bubble" style="background: rgba(245, 158, 11, 0.2); border-color: rgba(245, 158, 11, 0.4);">
                        <i class="fas fa-calendar-alt text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Split -->
        <div class="col-xl-3 col-md-6">
            <div class="card h-100" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.2) 0%, rgba(11, 37, 69, 0.85) 100%); border: 1px solid rgba(139, 92, 246, 0.3) !important;">
                <div class="card-body p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">الأجهزة</div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small"><i class="fas fa-desktop me-1 text-primary"></i> Desktop</span>
                        <span class="fw-bold text-white"><?php echo e($visitStats['desktop']); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small"><i class="fas fa-mobile-alt me-1 text-success"></i> Mobile</span>
                        <span class="fw-bold text-white"><?php echo e($visitStats['mobile']); ?></span>
                    </div>
                    <?php
                        $total = $visitStats['desktop'] + $visitStats['mobile'];
                        $desktopPct = $total > 0 ? round(($visitStats['desktop'] / $total) * 100) : 0;
                    ?>
                    <div class="progress mt-3" style="height: 6px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-primary" style="width: <?php echo e($desktopPct); ?>%; border-radius: 3px 0 0 3px;"></div>
                        <div class="progress-bar bg-success" style="width: <?php echo e(100 - $desktopPct); ?>%; border-radius: 0 3px 3px 0;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Monthly Views & Engagement Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div class="fw-bold d-flex align-items-center text-white">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        <span>مخطط نمو الزيارات الشهري (Traffic Analytics)</span>
                    </div>
                    <span class="badge rounded-pill" style="background: rgba(24, 146, 234, 0.15); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.3);">
                        آخر 6 أشهر
                    </span>
                </div>
                <div class="card-body p-4">
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="trafficGrowthChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Breakdown Doughnut Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div class="fw-bold d-flex align-items-center text-white">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        <span>توزيع الأجهزة</span>
                    </div>
                    <span class="badge rounded-pill" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3);">
                        بيانات حقيقية
                    </span>
                </div>
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center">
                    <div style="position: relative; height: 200px; width: 100%;">
                        <canvas id="deviceChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-around w-100 mt-3 text-center small text-muted">
                        <div>
                            <span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: #1892EA;"></span>
                            Desktop (<?php echo e($visitStats['desktop']); ?>)
                        </div>
                        <div>
                            <span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: #10b981;"></span>
                            Mobile (<?php echo e($visitStats['mobile']); ?>)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Server Health & Environment Metrics Widget -->
    <div class="card mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold d-flex align-items-center text-white">
                <i class="fas fa-server text-info me-2"></i>
                <span>حالة النظام وبيئة التشغيل (Server &amp; Performance Health)</span>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success" style="font-size: 11px;">
                <i class="fas fa-circle-check me-1"></i> النظام يعمل بكفاءة صاروخية
            </span>
        </div>
        <div class="card-body p-4">
            <div class="row g-3 text-center">
                <div class="col-md-2 col-6">
                    <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                        <div class="text-muted small mb-1">إصدار PHP</div>
                        <div class="fw-bold text-white fs-5"><?php echo e($systemHealth['php_version']); ?></div>
                        <span class="badge bg-primary-subtle text-primary mt-1" style="font-size: 10px;">FastCGI / CLI</span>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                        <div class="text-muted small mb-1">إطار العمل</div>
                        <div class="fw-bold text-white fs-5">v<?php echo e($systemHealth['laravel_version']); ?></div>
                        <span class="badge bg-danger-subtle text-danger mt-1" style="font-size: 10px;">Laravel Framework</span>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                        <div class="text-muted small mb-1">قاعدة البيانات</div>
                        <div class="fw-bold text-white fs-5">MySQL 8.0</div>
                        <span class="badge bg-success-subtle text-success mt-1" style="font-size: 10px;">متصلة ومحسنة</span>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                        <div class="text-muted small mb-1">محرك الصور</div>
                        <div class="fw-bold text-white fs-5">GD Turbo</div>
                        <span class="badge bg-info-subtle text-info mt-1" style="font-size: 10px;">WebP + Auto Compress</span>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                        <div class="text-muted small mb-1">الحد الأقصى للرفع</div>
                        <div class="fw-bold text-white fs-5"><?php echo e($systemHealth['max_upload_size']); ?></div>
                        <span class="badge bg-warning-subtle text-warning mt-1" style="font-size: 10px;">Post: <?php echo e($systemHealth['post_max_size']); ?></span>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 rounded-3" style="background: rgba(7, 21, 39, 0.6); border: 1px solid rgba(24, 146, 234, 0.15);">
                        <div class="text-muted small mb-1">الذاكرة المتاحة</div>
                        <div class="fw-bold text-white fs-5"><?php echo e($systemHealth['memory_limit']); ?></div>
                        <span class="badge bg-secondary-subtle text-white mt-1" style="font-size: 10px;">Memory Safe</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Grid -->
    <div class="row g-4 mb-4">
        <!-- Recent Messages Widget -->
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div class="fw-bold d-flex align-items-center text-white">
                        <i class="fas fa-envelope text-warning me-2"></i>
                        <span>أحدث رسائل التواصل الواردة</span>
                    </div>
                    <a href="<?php echo e(route('dashboard.contacts.index')); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        عرض الكل
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>المرسل</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>التاريخ</th>
                                    <th class="text-center">إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-2 fw-bold"
                                                     style="width: 34px; height: 34px; background: rgba(24, 146, 234, 0.25); border: 1px solid rgba(24, 146, 234, 0.4); font-size: 0.85rem;">
                                                    <?php echo e(mb_substr($message->name, 0, 1)); ?>

                                                </div>
                                                <div class="fw-semibold text-white"><?php echo e($message->name); ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted small"><?php echo e($message->email); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">
                                                <?php echo e($message->created_at->diffForHumans()); ?>

                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('dashboard.contacts.index')); ?>" class="btn btn-sm btn-outline-info rounded-pill" title="عرض الرسالة">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                                            لا توجد رسائل واردة حتى الآن
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Projects Widget -->
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div class="fw-bold d-flex align-items-center text-white">
                        <i class="fas fa-laptop-code text-primary me-2"></i>
                        <span>أحدث المشاريع المضافة</span>
                    </div>
                    <a href="<?php echo e(route('dashboard.projects.index')); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        عرض الكل
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>المشروع</th>
                                    <th>الرابط</th>
                                    <th>تاريخ الإضافة</th>
                                    <th class="text-center">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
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
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo e($projImage); ?>"
                                                     alt="<?php echo e($project->name); ?>"
                                                     class="rounded me-2 border"
                                                     style="width: 44px; height: 44px; object-fit: cover; border-color: rgba(24, 146, 234, 0.25) !important;">
                                                <div class="fw-semibold text-white"><?php echo e($project->name); ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if($project->link): ?>
                                                <a href="<?php echo e($project->link); ?>" target="_blank" class="small text-primary text-decoration-none">
                                                    <i class="fas fa-external-link-alt me-1"></i> فتح الرابط
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">بدون رابط</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.08); color: #A0B2C6; border: 1px solid rgba(255, 255, 255, 0.1);">
                                                <?php echo e($project->created_at->format('Y-m-d')); ?>

                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('dashboard.projects.edit', $project->id)); ?>" class="btn btn-sm btn-outline-success rounded-pill" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="fas fa-folder-open fa-2x mb-2 d-block opacity-50"></i>
                                            لم يتم إضافة أي مشاريع بعد
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Referers Widget -->
    <?php if(!empty($topReferers)): ?>
    <div class="card mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold d-flex align-items-center text-white">
                <i class="fas fa-share-alt text-info me-2"></i>
                <span>أبرز مصادر الزيارات (Top Referers)</span>
            </div>
            <span class="badge rounded-pill" style="background: rgba(24, 146, 234, 0.15); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.3);"><?php echo e(count($topReferers)); ?> مصادر</span>
        </div>
        <div class="card-body p-4">
            <?php $maxRef = max($topReferers); ?>
            <?php $__currentLoopData = $topReferers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $referer => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-muted text-truncate" style="max-width: 70%;"><?php echo e($referer); ?></span>
                    <span class="fw-bold text-white small"><?php echo e($count); ?> زيارة</span>
                </div>
                <div class="progress" style="height: 6px; background: rgba(255,255,255,0.08); border-radius: 3px;">
                    <div class="progress-bar" style="width: <?php echo e($maxRef > 0 ? round(($count/$maxRef)*100) : 0); ?>%; background: linear-gradient(90deg, #1892EA, #56b6fc); border-radius: 3px;"></div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // ── Traffic Growth Area Chart (Real Data from DB) ──────────────────
        const trafficCtx = document.getElementById('trafficGrowthChart');
        if (trafficCtx) {
            const gradientBg = trafficCtx.getContext('2d').createLinearGradient(0, 0, 0, 260);
            gradientBg.addColorStop(0, 'rgba(24, 146, 234, 0.45)');
            gradientBg.addColorStop(1, 'rgba(24, 146, 234, 0.0)');

            new Chart(trafficCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($monthlyLabels, 15, 512) ?>,
                    datasets: [{
                        label: 'زيارات البورتفوليو',
                        data: <?php echo json_encode($monthlyVisits, 15, 512) ?>,
                        borderColor: '#1892EA',
                        borderWidth: 3,
                        backgroundColor: gradientBg,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#1892EA',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(7, 21, 39, 0.95)',
                            titleColor: '#FFFFFF',
                            bodyColor: '#A0B2C6',
                            borderColor: '#1892EA',
                            borderWidth: 1,
                            padding: 10,
                            callbacks: {
                                label: ctx => ` ${ctx.parsed.y} زيارة`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#A0B2C6', font: { family: 'Cairo' } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#A0B2C6', font: { family: 'Cairo' } }
                        }
                    }
                }
            });
        }

        // ── Device Breakdown Doughnut Chart (Real Data from DB) ────────────
        const deviceCtx = document.getElementById('deviceChart');
        if (deviceCtx) {
            new Chart(deviceCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Desktop', 'Mobile', 'Other'],
                    datasets: [{
                        data: <?php echo json_encode($deviceData, 15, 512) ?>,
                        backgroundColor: ['#1892EA', '#10b981', '#f59e0b'],
                        borderColor: '#071527',
                        borderWidth: 3,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(7, 21, 39, 0.95)',
                            titleColor: '#FFFFFF',
                            bodyColor: '#A0B2C6',
                            borderColor: '#1892EA',
                            borderWidth: 1,
                            padding: 10,
                            callbacks: {
                                label: ctx => ` ${ctx.label}: ${ctx.parsed} زيارة`
                            }
                        }
                    },
                    cutout: '72%'
                }
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/dashboard/index.blade.php ENDPATH**/ ?>