<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Mahmoud Ebrahim Portfolio Dashboard" />
    <meta name="author" content="Mahmoud Ebrahim" />
    <title><?php echo $__env->yieldContent('title', 'لوحة التحكم | Mahmoud.dev'); ?></title>

    <!-- Favicon  -->
    <link rel="icon" href="<?php echo e(asset('front/images/m1.jpg')); ?>">

    <!-- Google Fonts: Cairo & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="<?php echo e(asset('dashboard/css/styles.css')); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bs-primary: #1892EA;
            --bs-primary-rgb: 24, 146, 234;
            --bg-dark-1: #071527;
            --bg-dark-2: #0B2545;
            --text-heading: #FFFFFF;
            --text-muted: #A0B2C6;
        }

        body {
            font-family: 'Cairo', 'Outfit', sans-serif;
            background: linear-gradient(135deg, #071527 0%, #0B2545 100%) !important;
            color: #FFFFFF;
            min-height: 100vh;
        }

        /* ══════════════════════════════════════════════════════
           RTL Layout Alignment & Fully Responsive Sidebar Drawer
           ══════════════════════════════════════════════════════ */
        /* Top Navbar */
        .sb-topnav.bg-dark {
            background: rgba(6, 15, 30, 0.98) !important;
            border-bottom: 1px solid rgba(24, 146, 234, 0.18) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            height: 56px;
        }

        /* Desktop (>= 992px): Fixed Right Sidebar */
        @media (min-width: 992px) {
            html[dir="rtl"] .sb-nav-fixed #layoutSidenav #layoutSidenav_nav {
                position: fixed !important;
                top: 56px !important;
                bottom: 0 !important;
                right: 0 !important;
                left: auto !important;
                width: 260px !important;
                height: calc(100vh - 56px) !important;
                background: #060f1e !important;
                border-left: 1px solid rgba(24, 146, 234, 0.12) !important;
                border-right: none !important;
                z-index: 1038;
                transform: translateX(0) !important;
                transition: transform 0.25s ease !important;
            }

            html[dir="rtl"] .sb-nav-fixed #layoutSidenav #layoutSidenav_content {
                padding-right: 260px !important;
                padding-left: 0 !important;
                margin-right: 0 !important;
                margin-left: 0 !important;
                min-height: calc(100vh - 56px);
                background: transparent !important;
                transition: padding-right 0.25s ease !important;
            }

            /* When collapsed on desktop */
            html[dir="rtl"] body.sb-sidenav-toggled #layoutSidenav #layoutSidenav_nav {
                transform: translateX(100%) !important;
            }
            html[dir="rtl"] body.sb-sidenav-toggled #layoutSidenav #layoutSidenav_content {
                padding-right: 0 !important;
            }
        }

        /* Mobile & Tablets (< 992px): Smooth Slide-in Drawer from the RIGHT */
        @media (max-width: 991.98px) {
            html[dir="rtl"] .sb-nav-fixed #layoutSidenav #layoutSidenav_content {
                padding-right: 0 !important;
                padding-left: 0 !important;
                margin-right: 0 !important;
                margin-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
            }

            /* Hidden by default off the right edge */
            html[dir="rtl"] #layoutSidenav #layoutSidenav_nav,
            html[dir="rtl"] .sb-nav-fixed #layoutSidenav #layoutSidenav_nav {
                position: fixed !important;
                top: 56px !important;
                bottom: 0 !important;
                right: 0 !important;
                left: auto !important;
                width: 280px !important;
                max-width: 85vw !important;
                height: calc(100vh - 56px) !important;
                background: #060f1e !important;
                border-left: 1px solid rgba(24, 146, 234, 0.2) !important;
                border-right: none !important;
                z-index: 1050 !important;
                transform: translateX(100%) !important;
                transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1) !important;
                box-shadow: none !important;
            }

            /* When user taps hamburger: Slide into view */
            body.sb-sidenav-toggled #layoutSidenav #layoutSidenav_nav,
            html[dir="rtl"] body.sb-sidenav-toggled #layoutSidenav #layoutSidenav_nav {
                transform: translateX(0) !important;
                box-shadow: -10px 0 35px rgba(0, 0, 0, 0.75) !important;
            }

            /* Dark Blur Backdrop Overlay on Mobile */
            body.sb-sidenav-toggled #layoutSidenav::after {
                content: "";
                position: fixed;
                top: 56px;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(4, 11, 20, 0.65);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                z-index: 1045;
                animation: drawerBackdropFade 0.2s ease;
            }

            @keyframes drawerBackdropFade {
                from { opacity: 0; }
                to { opacity: 1; }
            }
        }

        /* Override sb-sidenav-dark */
        .sb-sidenav-dark {
            background: #060f1e !important;
        }
        /* Hide old nav-link styles since sidebar has its own */
        .sb-sidenav .sb-sidenav-menu .nav-link {
            display: none;
        }

        /* Cards & Glassmorphism */
        .card {
            background: rgba(11, 37, 69, 0.65) !important;
            border: 1px solid rgba(24, 146, 234, 0.2) !important;
            backdrop-filter: blur(16px);
            border-radius: 16px;
            color: #FFFFFF;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-header {
            background: rgba(7, 21, 39, 0.5) !important;
            border-bottom: 1px solid rgba(24, 146, 234, 0.15) !important;
            color: #FFFFFF;
        }
        .card-footer {
            background: rgba(7, 21, 39, 0.4) !important;
            border-top: 1px solid rgba(24, 146, 234, 0.15) !important;
        }

        /* KPI Cards */
        .kpi-card {
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(24, 146, 234, 0.25) !important;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(24, 146, 234, 0.25);
        }
        .kpi-icon-bubble {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
        }

        /* Tables in Dark Mode */
        .table {
            color: #FFFFFF !important;
            border-color: rgba(24, 146, 234, 0.15) !important;
            margin-bottom: 0;
        }
        .table thead th {
            background-color: rgba(7, 21, 39, 0.75) !important;
            color: #A0B2C6 !important;
            font-weight: 700;
            border-bottom: 2px solid rgba(24, 146, 234, 0.25) !important;
            font-size: 0.85rem;
            padding: 0.85rem 1rem;
        }
        .table tbody td {
            vertical-align: middle;
            font-size: 0.92rem;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(24, 146, 234, 0.1) !important;
            color: #E2E8F0;
        }
        .table-hover tbody tr:hover td {
            background-color: rgba(24, 146, 234, 0.08) !important;
            color: #FFFFFF;
        }

        /* Form Controls */
        .form-control, .form-select {
            background-color: rgba(7, 21, 39, 0.75) !important;
            border: 1px solid rgba(24, 146, 234, 0.25) !important;
            color: #FFFFFF !important;
            border-radius: 10px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1892EA !important;
            box-shadow: 0 0 0 3px rgba(24, 146, 234, 0.25) !important;
            background-color: rgba(7, 21, 39, 0.95) !important;
        }
        .form-control::placeholder {
            color: #64748b !important;
        }

        /* Buttons */
        .btn-primary {
            background: #1892EA !important;
            border-color: #1892EA !important;
            color: #FFFFFF !important;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(24, 146, 234, 0.35);
        }
        .btn-primary:hover {
            background: #1277bf !important;
            border-color: #1277bf !important;
            box-shadow: 0 6px 20px rgba(24, 146, 234, 0.5);
            transform: translateY(-1px);
        }
        .btn-outline-primary {
            color: #1892EA !important;
            border-color: #1892EA !important;
        }
        .btn-outline-primary:hover {
            background: #1892EA !important;
            color: #FFFFFF !important;
        }
        .btn-outline-secondary {
            color: #A0B2C6 !important;
            border-color: rgba(160, 178, 198, 0.3) !important;
        }
        .btn-outline-secondary:hover {
            background: rgba(160, 178, 198, 0.15) !important;
            color: #FFFFFF !important;
        }

        /* Typography & Utilities */
        .text-primary {
            color: #1892EA !important;
        }
        .text-muted {
            color: #A0B2C6 !important;
        }
        .bg-primary {
            background-color: #1892EA !important;
        }

        /* Custom Dropdown in Dark */
        .dropdown-menu {
            background: rgba(11, 37, 69, 0.98) !important;
            border: 1px solid rgba(24, 146, 234, 0.25) !important;
            backdrop-filter: blur(20px);
            color: #FFFFFF;
        }
        .dropdown-item {
            color: #A0B2C6;
            transition: all 0.2s ease;
        }
        .dropdown-item:hover {
            background: rgba(24, 146, 234, 0.15);
            color: #FFFFFF;
        }
        .dropdown-divider {
            border-color: rgba(24, 146, 234, 0.15);
        }
    </style>
</head>

<body class="sb-nav-fixed">
    
    <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalff09156f73c896030ee75284e9b2c466)): ?>
<?php $attributes = $__attributesOriginalff09156f73c896030ee75284e9b2c466; ?>
<?php unset($__attributesOriginalff09156f73c896030ee75284e9b2c466); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalff09156f73c896030ee75284e9b2c466)): ?>
<?php $component = $__componentOriginalff09156f73c896030ee75284e9b2c466; ?>
<?php unset($__componentOriginalff09156f73c896030ee75284e9b2c466); ?>
<?php endif; ?>

    <div id="layoutSidenav">
        
        <?php if (isset($component)) { $__componentOriginalf66f8b7093f8594c45ed115b9f164e98 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf66f8b7093f8594c45ed115b9f164e98 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.slidebar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('slidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf66f8b7093f8594c45ed115b9f164e98)): ?>
<?php $attributes = $__attributesOriginalf66f8b7093f8594c45ed115b9f164e98; ?>
<?php unset($__attributesOriginalf66f8b7093f8594c45ed115b9f164e98); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf66f8b7093f8594c45ed115b9f164e98)): ?>
<?php $component = $__componentOriginalf66f8b7093f8594c45ed115b9f164e98; ?>
<?php unset($__componentOriginalf66f8b7093f8594c45ed115b9f164e98); ?>
<?php endif; ?>

        
        <div id="layoutSidenav_content">
            <div class="container-fluid px-4 py-4">

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm border-0 mb-4" role="alert" style="border-radius: 12px;">
                        <i class="fas fa-check-circle fa-lg me-2"></i>
                        <div><?php echo e(session('success')); ?></div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm border-0 mb-4" role="alert" style="border-radius: 12px;">
                        <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                        <div><?php echo e(session('error')); ?></div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 12px;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-circle fa-lg me-2"></i>
                            <strong>يرجى تصحيح الأخطاء التالية:</strong>
                        </div>
                        <ul class="mb-0 ps-3">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>

            
            <footer class="py-3 mt-auto" style="background: rgba(7, 21, 39, 0.95); border-top: 1px solid rgba(24, 146, 234, 0.15);">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small text-muted">
                        <div>&copy; <?php echo e(date('Y')); ?> <strong class="text-white">Mahmoud Ebrahim</strong> — لوحة التحكم الإدارية</div>
                        <div>
                            <span class="badge" style="background: rgba(24, 146, 234, 0.15); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.3);">Laravel <?php echo e(app()->version()); ?></span>
                            <span class="badge ms-1" style="background: rgba(24, 146, 234, 0.15); color: #1892EA; border: 1px solid rgba(24, 146, 234, 0.3);">PHP <?php echo e(PHP_VERSION); ?></span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="<?php echo e(asset('dashboard/js/scripts.js')); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Global safe delete helper
        function confirmDelete(event, formElement, title = 'هل أنت متأكد من الحذف؟', text = 'لن تتمكن من استرجاع هذا العنصر بعد حذفه!') {
            event.preventDefault();
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'نعم، قم بالحذف',
                cancelButtonText: 'إلغاء',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    formElement.submit();
                }
            });
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/layouts/dashboard.blade.php ENDPATH**/ ?>