<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Sidebar Toggle (Right side in RTL) -->
    <button class="btn btn-link btn-sm text-white px-2 me-2 ms-1" id="sidebarToggle"
            style="opacity:0.85; transition: opacity 0.15s; font-size:1.15rem;" title="تبديل القائمة">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Brand Logo -->
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo e(route('dashboard.index')); ?>">
        <span style="
            display:inline-flex; align-items:center; justify-content:center;
            width:32px; height:32px;
            background: rgba(24, 146, 234, 0.18);
            border: 1px solid rgba(24, 146, 234, 0.45);
            border-radius: 8px;
            font-size: 0.8rem; font-weight: 700;
            color: #1892EA; font-family: monospace;
        ">&lt;/&gt;</span>
        <span class="text-white" style="font-size:0.95rem; letter-spacing:-0.01em;">لوحة التحكم</span>
    </a>

    <!-- Visit Frontend Site Button -->
    <a class="btn btn-sm rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-2"
       href="<?php echo e(route('home')); ?>" target="_blank"
       style="background: rgba(24, 146, 234, 0.12); border: 1px solid rgba(24, 146, 234, 0.5); color: #56b6fc;
              font-size:0.8rem; font-weight:600;
              transition: background 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;"
       onmouseenter="this.style.background='rgba(24,146,234,0.25)';this.style.color='#fff';this.style.boxShadow='0 0 12px rgba(24,146,234,0.4)';"
       onmouseleave="this.style.background='rgba(24,146,234,0.12)';this.style.color='#56b6fc';this.style.boxShadow='none';">
        <i class="fas fa-globe" style="font-size:0.75rem;"></i>
        <span>زيارة الموقع</span>
    </a>

    <!-- Flex Spacer -->
    <div class="flex-grow-1"></div>

    <!-- Notifications & User Dropdown -->
    <ul class="navbar-nav d-flex align-items-center pe-3">
        
        <li class="nav-item dropdown me-3">
            <a class="nav-link position-relative text-white" href="#" id="contactsDropdown" role="button" 
               data-bs-toggle="dropdown" aria-expanded="false" title="الرسائل الواردة">
                <i class="fa-solid fa-envelope fa-lg"></i>
                <?php
                    $unreadCount = auth()->check() ? auth()->user()->unreadNotifications
                                    ->where('data.contact_id', '!=', null)
                                    ->count() : 0;
                ?>
                <?php if($unreadCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size: 10px; padding: 3px 6px; box-shadow: 0 0 8px rgba(220, 53, 69, 0.8);">
                        <?php echo e($unreadCount); ?>

                    </span>
                <?php endif; ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0" 
                aria-labelledby="contactsDropdown" 
                style="width: 320px; max-height: 400px; overflow-y: auto; border-radius: 14px; background: rgba(11, 37, 69, 0.98); border: 1px solid rgba(24, 146, 234, 0.25);">
                
                <li class="dropdown-header fw-bold p-3 d-flex justify-content-between align-items-center"
                    style="background: rgba(7, 21, 39, 0.95); border-bottom: 1px solid rgba(24, 146, 234, 0.2); color: #FFFFFF;">
                    <span><i class="fas fa-inbox text-primary me-2"></i> الرسائل غير المقروءة</span>
                    <span class="badge rounded-pill" style="background: #1892EA;"><?php echo e($unreadCount); ?></span>
                </li>

                <?php if(auth()->check()): ?>
                    <?php $__empty_1 = true; $__currentLoopData = auth()->user()->unreadNotifications->where('data.contact_id', '!=', null)->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li>
                            <a href="<?php echo e(route('notifications.read', $notification->id)); ?>" 
                               class="dropdown-item p-3"
                               style="border-bottom: 1px solid rgba(24, 146, 234, 0.1); color: #E2E8F0;">
                                <div class="d-flex align-items-start">
                                    <div class="me-2 text-primary">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <div class="flex-grow-1 small">
                                        <div class="fw-semibold text-truncate" style="max-width: 220px; color: #FFFFFF;">
                                            <?php echo e($notification->data['message'] ?? 'رسالة تواصل جديدة'); ?>

                                        </div>
                                        <span class="text-muted" style="font-size: 11px;">
                                            <?php echo e($notification->created_at->diffForHumans()); ?>

                                        </span>
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="p-4 text-center text-muted small">
                            <i class="fas fa-envelope-open fa-2x mb-2 d-block opacity-50"></i>
                            لا توجد رسائل جديدة غير مقروءة
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <li class="p-2 text-center" style="background: rgba(7, 21, 39, 0.8);">
                    <a class="text-primary small fw-bold text-decoration-none" 
                       href="<?php echo e(route('dashboard.contacts.index')); ?>">
                        عرض كل الرسائل <i class="fas fa-arrow-left ms-1"></i>
                    </a>
                </li>
            </ul>
        </li>

        <!-- User Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center text-white" id="navbarDropdown" href="#" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle fa-lg me-2 text-primary"></i>
                <span class="d-none d-md-inline small fw-semibold"><?php echo e(auth()->user()->name ?? 'Admin'); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown" 
                style="border-radius: 14px; min-width: 220px; background: rgba(11, 37, 69, 0.98); border: 1px solid rgba(24, 146, 234, 0.25);">
                <li class="px-3 py-3 border-bottom" style="border-color: rgba(24, 146, 234, 0.15) !important;">
                    <div class="small text-muted">مرحباً بك</div>
                    <div class="fw-bold text-white"><?php echo e(auth()->user()->name ?? 'Admin'); ?></div>
                    <div class="text-muted small" style="font-size: 11px;"><?php echo e(auth()->user()->email ?? ''); ?></div>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="<?php echo e(route('home')); ?>" target="_blank">
                        <i class="fas fa-external-link-alt me-2 text-primary"></i> زيارة الموقع
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="<?php echo e(route('dashboard.users.index')); ?>">
                        <i class="fas fa-users-cog me-2 text-primary"></i> إدارة المستخدمين
                    </a>
                </li>
                <li><hr class="dropdown-divider" style="border-color: rgba(24, 146, 234, 0.15);" /></li>
                <li>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" id="dashboardLogoutForm">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/components/nav.blade.php ENDPATH**/ ?>