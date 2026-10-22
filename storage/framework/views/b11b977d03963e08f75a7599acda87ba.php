<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- SEO Meta Tags -->
    <meta name="description"
        content="Mahmoud Ebrahim - Senior-grade Back-End Laravel Developer specializing in robust PHP architecture, scalable databases, and secure RESTful APIs.">
    <meta name="keywords" content="Mahmoud Ebrahim, Laravel Developer, PHP Developer, Backend Developer, REST API, MySQL, Egypt Web Developer">
    <meta name="author" content="Mahmoud Ebrahim">

    <!-- Open Graph -->
    <meta property="og:site_name" content="Mahmoud Ebrahim Portfolio" />
    <meta property="og:site" content="https://mahmoudebrahim.dev" />
    <meta property="og:title" content="Mahmoud Ebrahim | Back-End Laravel Developer" />
    <meta property="og:description"
        content="Passionate Back-End Developer specialized in Laravel, PHP, MySQL, and REST APIs. Explore my portfolio and live projects." />
    <meta property="og:image" content="<?php echo e(asset('front/images/porto.jpg')); ?>" />
    <meta property="og:url" content="https://mahmoudebrahim.dev" />
    <meta property="og:type" content="website" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Mahmoud Ebrahim | Back-End Laravel Developer">
    <meta name="twitter:description" content="Explore my portfolio, featured Laravel systems, and back-end architecture.">
    <meta name="twitter:image" content="<?php echo e(asset('front/images/porto.jpg')); ?>">

    <title>Mahmoud Ebrahim | Back-End Laravel Developer</title>

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap"
        rel="stylesheet">

    <!-- DNS Prefetch & Performance Hints -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <!-- Preload Critical Assets -->
    <link rel="preload" href="<?php echo e(asset('front/css/bootstrap.min.css')); ?>" as="style">
    <link rel="preload" href="<?php echo e(asset('front/css/styles.css')); ?>" as="style">
    <link rel="preload" href="<?php echo e(asset('front/images/porto.webp')); ?>" as="image" type="image/webp" fetchpriority="high">

    <!-- Core Stylesheets -->
    <link href="<?php echo e(asset('front/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('front/css/fontawesome-all.css')); ?>" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="<?php echo e(asset('front/css/fontawesome-all.css')); ?>" rel="stylesheet"></noscript>
    <link href="<?php echo e(asset('front/css/styles.css')); ?>" rel="stylesheet">

    <!-- Smooth Scroll & Reveal Animations -->
    <style>
        html { scroll-behavior: smooth; }

        /* ── Scroll Reveal Base ──────────────────────────────── */
        .sr {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sr.visible { opacity: 1; transform: translateY(0); }

        /* Variants */
        .sr-left  {
            opacity: 0;
            transform: translateX(-24px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sr-right {
            opacity: 0;
            transform: translateX(24px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sr-scale {
            opacity: 0;
            transform: scale(0.94);
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sr-left.visible, .sr-right.visible, .sr-scale.visible { opacity: 1; transform: none; }

        /* Stagger delays — lightweight */
        .sr-d1 { transition-delay: 0.04s; }
        .sr-d2 { transition-delay: 0.08s; }
        .sr-d3 { transition-delay: 0.12s; }
        .sr-d4 { transition-delay: 0.16s; }
        .sr-d5 { transition-delay: 0.20s; }
    </style>

    <!-- Optimized Favicon -->
    <link rel="icon" type="image/png" sizes="64x64" href="<?php echo e(asset('front/images/favicon-64.png')); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>">
</head>

<body data-spy="scroll" data-target=".fixed-top" data-offset="100">

    <!-- Ambient Background Mesh Glow -->
    <div class="ambient-glow ambient-glow-1"></div>
    <div class="ambient-glow ambient-glow-2"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark app-navbar" id="mainNavbar">
        <div class="container-fluid px-lg-5">
            <!-- Brand Logo -->
            <a class="navbar-brand brand-logo page-scroll" href="<?php echo e(route('home')); ?>#header">
                <span class="brand-terminal">&lt;/&gt;</span>
                <span class="brand-text">Mahmoud<span class="brand-highlight">.dev</span></span>
            </a>

            <!-- Mobile Toggler -->
            <button class="navbar-toggler p-0 border-0 custom-toggler" type="button" data-toggle="offcanvas" aria-label="Toggle navigation">
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
            </button>

            <!-- Navbar Links & Actions -->
            <div class="navbar-collapse offcanvas-collapse" id="navbarsExampleDefault">
                <!-- Center Navigation Anchor Links -->
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#header">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#experience">Experience</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#tools">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="<?php echo e(route('home')); ?>#contact">Contact</a>
                    </li>
                </ul>

                <!-- Right Side Actions & Social Links -->
                <div class="nav-actions-wrap d-flex align-items-center flex-wrap">
                    <!-- All Projects Button -->
                    <a class="nav-action-btn nav-all-btn" href="<?php echo e(route('all')); ?>">
                        <i class="fas fa-th-large me-1"></i> All Projects
                    </a>

                    <!-- Admin Dashboard Link (if admin) -->
                    <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>
                        <a class="nav-action-btn nav-dashboard-btn" href="<?php echo e(route('dashboard.index')); ?>" title="لوحة التحكم الإدارية">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    <?php endif; ?>

                    <!-- Authenticated User or Account Dropdown -->
                    <div class="dropdown d-inline-block">
                        <a class="nav-action-btn account-btn dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i>
                            <span><?php echo e(Auth::check() ? (Auth::user()->name ?: 'Account') : 'Account'); ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right custom-dropdown-menu" aria-labelledby="dropdown01">
                            <?php if(Auth::check()): ?>
                                <div class="dropdown-header text-muted small">Signed in as <strong><?php echo e(Auth::user()->name); ?></strong></div>
                                <?php if(Auth::user()->role == 'admin'): ?>
                                    <a class="dropdown-item" href="<?php echo e(route('dashboard.index')); ?>">
                                        <i class="fas fa-tachometer-alt me-2 text-info"></i> Dashboard
                                    </a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            <?php else: ?>
                                <a class="dropdown-item" href="<?php echo e(route('login')); ?>">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login
                                </a>
                                <a class="dropdown-item" href="<?php echo e(route('register')); ?>">
                                    <i class="fas fa-user-plus me-2"></i> Register
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Navbar Social Quick Links -->
                    <div class="nav-social-wrap d-flex align-items-center">
                        <a href="https://linkedin.com/in/mahmoud-ebrahim-dev" target="_blank" class="nav-social-btn" title="LinkedIn Profile">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://github.com/MahmoudEbrahimmm" target="_blank" class="nav-social-btn" title="GitHub Profile">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://wa.me/201004976135" target="_blank" class="nav-social-btn nav-social-whatsapp" title="WhatsApp Direct Chat">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

            </div> <!-- end of navbar-collapse -->
        </div> <!-- end of container -->
    </nav>
    <!-- end of navigation -->

    <!-- Main Content -->
    <main class="main-content-wrapper">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Modern Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row align-items-center py-5">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <a class="brand-logo footer-brand mb-3 d-inline-block" href="#header">
                        <span class="brand-terminal">&lt;/&gt;</span>
                        <span class="brand-text">Mahmoud<span class="brand-highlight">.dev</span></span>
                    </a>
                    <p class="footer-desc text-muted mb-3">
                        Results-driven Backend Developer specializing in PHP &amp; Laravel. Proven track record in architecting scalable SaaS platforms, ERP systems, and secure RESTful APIs.
                    </p>
                    <div class="footer-status-pill">
                        <span class="status-indicator-dot"></span> Available for Freelance &amp; Full-Time Roles
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h6 class="footer-heading text-white fw-bold mb-3">Quick Navigation</h6>
                    <ul class="footer-links list-unstyled mb-0">
                        <li><a href="<?php echo e(route('home')); ?>#header" class="page-scroll">Home</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#about" class="page-scroll">About Me</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#experience" class="page-scroll">Experience</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#services" class="page-scroll">Services</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#tools" class="page-scroll">Skills &amp; Tools</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#projects" class="page-scroll">Featured Projects</a></li>
                        <li><a href="<?php echo e(route('all')); ?>">All Projects Archive</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#contact" class="page-scroll">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading text-white fw-bold mb-3">Connect With Me</h6>
                    <p class="text-muted small mb-3">Based in Mansoura, Egypt • Open for Remote Worldwide &amp; Relocation.</p>
                    <div class="footer-socials d-flex flex-wrap gap-2">
                        <a href="https://linkedin.com/in/mahmoud-ebrahim-dev" target="_blank" class="footer-social-btn" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://github.com/MahmoudEbrahimmm" target="_blank" class="footer-social-btn" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://wa.me/201004976135" target="_blank" class="footer-social-btn" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=mahmoud.backend.laravel@gmail.com" target="_blank" class="footer-social-btn" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://mahmoud-ebrahim.kesug.com/" target="_blank" class="footer-social-btn" title="Live Web Portfolio">
                            <i class="fas fa-globe"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom border-top border-secondary-dark py-4 text-center">
                <p class="mb-0 text-muted small">
                    &copy; <?php echo e(date('Y')); ?> <span class="text-white fw-semibold">Mahmoud Ebrahim</span>. Crafted with <i class="fas fa-heart text-danger"></i> using <span class="text-primary fw-semibold">Laravel</span>. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Floating Button -->
    <a href="#header" class="back-to-top-btn page-scroll" id="backToTopBtn" title="Back to Top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <!-- Scripts — all deferred for non-blocking page render -->
    <script src="<?php echo e(asset('front/js/jquery.min.js')); ?>" defer></script>
    <script src="<?php echo e(asset('front/js/bootstrap.min.js')); ?>" defer></script>
    <script src="<?php echo e(asset('front/js/jquery.easing.min.js')); ?>" defer></script>
    <script src="<?php echo e(asset('front/js/scripts.js')); ?>" defer></script>

    <script>
        // ── Scroll Reveal (IntersectionObserver) — smooth & non-blocking
        (function() {
            var els = document.querySelectorAll('.sr, .sr-left, .sr-right, .sr-scale');
            if (!els.length) return;

            var obs = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        requestAnimationFrame(function() {
                            e.target.classList.add('visible');
                        });
                        obs.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.04,
                rootMargin: '0px 0px 60px 0px'
            });

            els.forEach(function(el) { obs.observe(el); });
        })();
    </script>
</body>
</html>
<?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/layouts/front.blade.php ENDPATH**/ ?>