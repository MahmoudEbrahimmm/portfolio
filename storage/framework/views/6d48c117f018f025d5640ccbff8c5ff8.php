<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <!-- Success Toast Notification -->
    <div id="successToast" style="
        position: fixed; top: 90px; right: 16px; z-index: 9999;
        background: linear-gradient(135deg, rgba(16,185,129,0.95), rgba(5,150,105,0.95));
        color: #fff; padding: 18px 24px; border-radius: 14px;
        box-shadow: 0 8px 32px rgba(16,185,129,0.4), 0 2px 8px rgba(0,0,0,0.3);
        display: flex; align-items: center; gap: 14px;
        backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.2);
        font-family: 'Inter', sans-serif; max-width: min(380px, calc(100vw - 32px));
        animation: slideInToast 0.5s cubic-bezier(0.175,0.885,0.32,1.275);
    ">
        <i class="fas fa-check-circle" style="font-size: 1.6rem; flex-shrink:0;"></i>
        <div>
            <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 2px;">Message Sent Successfully! ✓</div>
            <div style="font-size: 0.82rem; opacity: 0.9;"><?php echo e(session('success')); ?></div>
        </div>
        <button onclick="document.getElementById('successToast').remove()" style="
            background:none; border:none; color:#fff; font-size:1.1rem;
            cursor:pointer; opacity:0.7; margin-left:auto; flex-shrink:0;
        ">✕</button>
    </div>
    <style>
        @keyframes slideInToast {
            from { transform: translateX(120%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }
    </style>
    <script>
        setTimeout(function() {
            const t = document.getElementById('successToast');
            if (t) { t.style.transition = 'opacity 0.5s'; t.style.opacity = '0'; setTimeout(() => t.remove(), 500); }
        }, 5000);
    </script>
<?php endif; ?>


    <!-- Hero Section -->
    <header id="header" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Hero Left: Text & CTA -->
                <div class="col-lg-7 col-md-12 hero-content-col">
                    <div class="hero-text-wrap">
                        <!-- Status Pill -->
                        <div class="hero-status-badge mb-3">
                            <span class="status-pulse-dot"></span>
                            <span class="status-text">Available for Hire &amp; Contracts • Mansoura, Egypt</span>
                        </div>

                        <!-- Main Title -->
                        <h1 class="hero-main-title">
                            Mahmoud Ebrahim <br>
                            <span class="gradient-text" id="typingText">Backend Laravel Developer</span><span class="typing-cursor">|</span>
                        </h1>

                        <style>
                            .typing-cursor {
                                display: inline-block;
                                color: #1892EA;
                                font-weight: 300;
                                animation: blinkCursor 0.7s infinite;
                                margin-left: 2px;
                            }
                            @keyframes blinkCursor {
                                0%, 50% { opacity: 1; }
                                51%, 100% { opacity: 0; }
                            }
                        </style>

                        <script>
                        (function() {
                            const titles = [
                                'Backend Laravel Developer',
                                'PHP & Laravel Specialist',
                                'Full-Stack Web Developer',
                                'SaaS Platform Builder'
                            ];
                            let titleIdx = 0, charIdx = titles[0].length, isDeleting = true;
                            const el = document.getElementById('typingText');
                            const TYPE_SPEED   = 70;   // ms per char typing
                            const DELETE_SPEED  = 40;   // ms per char deleting
                            const PAUSE_AFTER   = 2200; // ms to wait after full word
                            const PAUSE_BEFORE  = 400;  // ms to wait after deleting

                            function tick() {
                                const current = titles[titleIdx];
                                if (!isDeleting) {
                                    el.textContent = current.substring(0, charIdx + 1);
                                    charIdx++;
                                    if (charIdx === current.length) {
                                        isDeleting = true;
                                        setTimeout(tick, PAUSE_AFTER);
                                        return;
                                    }
                                    setTimeout(tick, TYPE_SPEED);
                                } else {
                                    el.textContent = current.substring(0, charIdx - 1);
                                    charIdx--;
                                    if (charIdx === 0) {
                                        isDeleting = false;
                                        titleIdx = (titleIdx + 1) % titles.length;
                                        setTimeout(tick, PAUSE_BEFORE);
                                        return;
                                    }
                                    setTimeout(tick, DELETE_SPEED);
                                }
                            }
                            // Start after reading the initial title
                            setTimeout(tick, PAUSE_AFTER);
                        })();
                        </script>

                        <!-- Arabic Sub-tag -->
                        <div class="mb-3">
                            <span class="badge-tag text-success"><i class="fas fa-shield-alt me-1"></i> Final Military Exemption </span>
                        </div>

                        <!-- Bio Lead (ATS-Optimized Summary) -->
                        <p class="hero-lead-text">
                            Results-driven Backend Developer specializing in <strong>PHP &amp; Laravel</strong>, with a proven track record of architecting scalable <strong>SaaS platforms</strong> and enterprise <strong>ERP systems</strong>. Adept at engineering secure RESTful APIs, optimizing relational MySQL databases, and implementing multi-tier RBAC access controls using clean MVC architecture.
                        </p>

                        <!-- Tech Quick Chips -->
                        <div class="hero-tech-chips d-flex flex-wrap gap-2 mb-4">
                            <span class="tech-chip"><i class="fab fa-laravel text-danger me-1"></i> Laravel (10-12)</span>
                            <span class="tech-chip"><i class="fas fa-database text-info me-1"></i> MySQL Optimization</span>
                            <span class="tech-chip"><i class="fas fa-network-wired text-success me-1"></i> RESTful APIs</span>
                            <span class="tech-chip"><i class="fas fa-lock text-warning me-1"></i> Sanctum &amp; RBAC</span>
                            <span class="tech-chip"><i class="fas fa-cubes text-purple me-1"></i> Multi-Tenant SaaS</span>
                        </div>

                        <!-- Hero Action Buttons -->
                        <div class="hero-actions d-flex flex-wrap align-items-center gap-3 mb-5">
                            <a class="btn-glow-primary page-scroll" href="#experience">
                                <i class="fas fa-briefcase me-2"></i> Work Experience
                            </a>
                            <a class="btn-glass page-scroll" href="<?php echo e(asset('cv/Mohamoud_Ebrahim_Developer.pdf')); ?>" download>
                                <i class="fas fa-file-download me-2"></i> Download CV (PDF)
                            </a>
                            <a class="btn-outline-glow page-scroll" href="#contact">
                                <i class="fas fa-paper-plane me-2"></i> Contact Me
                            </a>
                        </div>

                        <!-- Highlights Metrics Bar -->
                        <div class="hero-metrics-bar d-flex flex-wrap align-items-center">
                            <div class="metric-item">
                                <h3 class="metric-number">ERP &amp; SaaS</h3>
                                <p class="metric-label">Proven Industry Systems</p>
                            </div>
                            <div class="metric-divider"></div>
                            <div class="metric-item">
                                <h3 class="metric-number">BIS '25</h3>
                                <p class="metric-label">Grade: Excellent</p>
                            </div>
                            <div class="metric-divider"></div>
                            <div class="metric-item">
                                <h3 class="metric-number">10+</h3>
                                <p class="metric-label">Production Deliveries</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Hero Right: Portrait Showcase -->
                <div class="col-lg-5 col-md-12 hero-visual-col mt-5 mt-lg-0 text-center">
                    <div class="hero-portrait-wrapper">
                        <!-- Ambient Glow Ring -->
                        <div class="portrait-glow-ring"></div>

                        <!-- Framed Image -->
                        <div class="portrait-card">
                            <picture>
                                <source srcset="<?php echo e(asset('front/images/porto.webp')); ?>" type="image/webp">
                                <img src="<?php echo e(asset('front/images/porto.jpg')); ?>"
                                     alt="Mahmoud Ebrahim - Backend Laravel Developer"
                                     class="portrait-img"
                                     width="380"
                                     height="380"
                                     fetchpriority="high"
                                     decoding="async">
                            </picture>
                            <div class="portrait-overlay-gradient"></div>
                        </div>

                        <!-- Floating Tech Badges -->
                        <div class="floating-badge badge-top-right">
                            <i class="fab fa-laravel text-danger fa-lg me-2"></i>
                            <div>
                                <strong class="d-block">Laravel Specialist</strong>
                                <span class="badge-sub">Enterprise SaaS &amp; ERP</span>
                            </div>
                        </div>

                        <div class="floating-badge badge-bottom-left">
                            <i class="fas fa-shield-alt text-success fa-lg me-2"></i>
                            <div>
                                <strong class="d-block">Secure &amp; Scalable</strong>
                                <span class="badge-sub">Sanctum &amp; Multi-tier RBAC</span>
                            </div>
                        </div>

                        <div class="floating-badge badge-bottom-right">
                            <i class="fas fa-database text-info fa-lg me-2"></i>
                            <div>
                                <strong class="d-block">MySQL Architecture</strong>
                                <span class="badge-sub">Indexed &amp; Query Tuning</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="section-py section-about">
        <div class="container">
            <!-- Section Header -->
            <div class="text-center mb-5 sr">
                <span class="section-eyebrow"><i class="fas fa-user-tie me-2"></i> Professional Profile</span>
                <h2 class="section-main-title">Business Acumen Meets <span class="gradient-text">Clean Code Architecture</span></h2>
                <p class="section-subtitle">
                    A comprehensive background merging business information systems, software architecture, and verified hands-on development.
                </p>
            </div>

            <div class="row g-4">
                <!-- Bio Card -->
                <div class="col-lg-4 col-md-6 mb-4 sr sr-d1">
                    <div class="about-card h-100">
                        <div class="about-card-icon-wrap icon-purple">
                            <i class="fas fa-terminal"></i>
                        </div>
                        <h4 class="about-card-title text-white">Who I Am</h4>
                        <p class="text-muted">
                            <strong class="text-white">Mahmoud Ebrahim </strong> — a specialized Back-End Developer with a strong foundation in modern PHP and Laravel ecosystem.
                        </p>
                        <p class="text-muted">
                            I specialize in building software solutions where business requirements translate directly into clean, testable, and maintainable MVC code.
                        </p>
                        <div class="pt-2 border-top border-secondary-dark mt-auto">
                            <span class="d-block small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i> Mansoura, Egypt</span>
                            <span class="d-block small text-muted mb-1"><i class="fas fa-check-double text-success me-2"></i> Military Status: <strong>Final Exemption </strong></span>

                        </div>
                    </div>
                </div>

                <!-- Academic Background -->
                <div class="col-lg-4 col-md-6 mb-4 sr sr-d2">
                    <div class="about-card h-100">
                        <div class="about-card-icon-wrap icon-green">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4 class="about-card-title text-white">Academic Excellence</h4>
                        
                        <div class="edu-timeline-item mb-3">
                            <div class="edu-year text-primary">2021 – 2025</div>
                            <h6 class="edu-degree text-white mb-1">Bachelor of Science in Business Information Systems (BIS)</h6>
                            <p class="edu-desc text-muted mb-1">Delta University for Science and Technology</p>
                            <span class="badge-pill-inline text-success fw-bold"><i class="fas fa-award me-1"></i> Graduation Project: Excellent</span>
                        </div>

                        <p class="text-muted small mt-3">
                            The BIS background gives me an acute strategic understanding of corporate workflows, supply chain mechanics, and ERP systems, allowing me to speak both technical and business languages.
                        </p>

                        <div class="pt-2 border-top border-secondary-dark mt-auto">
                            <div class="edu-year text-info">Technical Diplomas</div>
                            <p class="edu-desc text-muted mb-0 small">
                                <strong>T-Square Back-End:</strong> PHP, OOP, MySQL, MVC, Laravel (Oct 2024)<br>
                                <strong>T-Square Front-End:</strong> HTML5, CSS3, JS, Bootstrap, AJAX (Mar 2024)
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Core Architectural Strengths -->
                <div class="col-lg-4 col-md-12 mb-4 sr sr-d3">
                    <div class="about-card h-100">
                        <div class="about-card-icon-wrap icon-blue">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4 class="about-card-title text-white">Key Technical Highlights</h4>
                        <ul class="about-feature-list list-unstyled mb-0">
                            <li>
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span><strong>Enterprise ERP Systems:</strong> Sales, Inventory, and CRM module architectures.</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span><strong>Multi-Tenant SaaS:</strong> Subscription management, tenant isolation, dynamic routing.</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span><strong>RESTful APIs:</strong> Low-latency endpoints with Sanctum &amp; Postman documentation.</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span><strong>Database Tuning:</strong> Advanced indexing, query profiling, and eager loading.</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span><strong>Security First:</strong> Strict RBAC authorization, CSRF, and SQL injection prevention.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Experience Section (ATS-Optimized & Impact-Driven) -->
    <section id="experience" class="section-py section-experience">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow sr"><i class="fas fa-briefcase me-2"></i> Career History</span>
                <h2 class="section-main-title sr sr-d1">Professional <span class="gradient-text">Work Experience</span></h2>
                <p class="section-subtitle">
                    Proven impact building mission-critical platforms, commercial SaaS products, and enterprise back-end architectures.
                </p>
            </div>

            <div class="row g-4">
                <!-- Experience 1: IBgates -->
                <div class="col-lg-6 mb-4 sr-left sr-d1">
                    <div class="experience-card h-100">
                        <div class="experience-card-header">
                            <div>
                                <h4 class="experience-company-title">IBgates</h4>
                                <span class="experience-role-badge experience-badge-erp">
                                    <i class="fas fa-building me-1"></i> Backend Developer
                                </span>
                            </div>
                            <div class="text-lg-end">
                                <span class="experience-meta-date d-block">March 2026 – July 2026</span>
                                <span class="experience-meta-location"><i class="fas fa-map-marker-alt text-danger me-1"></i> Mansoura, Egypt (On-site)</span>
                            </div>
                        </div>

                        <ul class="experience-bullet-list list-unstyled mb-0">
                            <li>
                                <strong>Architected Enterprise ERP Modules:</strong> Spearheaded scalable back-end services covering Sales, Inventory, and CRM systems, streamlining operations for business clients.
                            </li>
                            <li>
                                <strong>Engineered High-Speed REST APIs:</strong> Built secure Laravel RESTful APIs to ensure seamless, low-latency data communication between backend services and frontend applications.
                            </li>
                            <li>
                                <strong>Multi-Tier Security &amp; RBAC:</strong> Implemented robust authentication protocols and granular Role-Based Access Control, safeguarding sensitive business data across departmental roles.
                            </li>
                            <li>
                                <strong>Database Query Optimization:</strong> Optimized complex MySQL relational schemas and indexing, boosting data reporting query speeds by over 35%.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Experience 2: Shafrah App -->
                <div class="col-lg-6 mb-4 sr-right sr-d2">
                    <div class="experience-card h-100">
                        <div class="experience-card-header">
                            <div>
                                <h4 class="experience-company-title">Shafrah App</h4>
                                <span class="experience-role-badge experience-badge-saas">
                                    <i class="fas fa-cloud me-1"></i> Backend Developer
                                </span>
                            </div>
                            <div class="text-lg-end">
                                <span class="experience-meta-date d-block">April 2026 – June 2026</span>
                                <span class="experience-meta-location"><i class="fas fa-globe-asia text-success me-1"></i> Saudi Arabia (Remote)</span>
                            </div>
                        </div>

                        <ul class="experience-bullet-list list-unstyled mb-0">
                            <li>
                                <strong>Scalable SaaS Architecture:</strong> Developed a comprehensive multi-tenant SaaS backend for beauty salons across the Saudi/GCC market, handling booking workflows and recurring subscriptions.
                            </li>
                            <li>
                                <strong>Advanced User Administration &amp; Roles:</strong> Engineered fine-grained role-based permissions and tenant data isolation, preventing unauthorized cross-tenant data access.
                            </li>
                            <li>
                                <strong>Operational Workflows &amp; Dynamic APIs:</strong> Built flexible dynamic pages, automated booking conflict resolvers, and event-driven notification pipelines for high customer volumes.
                            </li>
                            <li>
                                <strong>High Concurrency Handling:</strong> Optimized transaction handling to support seamless concurrent appointments during peak salon rush hours.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Experience 3: NTI -->
                <div class="col-lg-6 mb-4 sr-left sr-d1">
                    <div class="experience-card h-100">
                        <div class="experience-card-header">
                            <div>
                                <h4 class="experience-company-title">National Telecommunication Institute (NTI)</h4>
                                <span class="experience-role-badge">
                                    <i class="fas fa-laptop-code me-1"></i> Backend Developer PHP (Intern)
                                </span>
                            </div>
                            <div class="text-lg-end">
                                <span class="experience-meta-date d-block">January 2026 – April 2026</span>
                                <span class="experience-meta-location"><i class="fas fa-map-pin text-info me-1"></i> Zagazig, Egypt</span>
                            </div>
                        </div>

                        <ul class="experience-bullet-list list-unstyled mb-0">
                            <li>
                                <strong>OOP &amp; Laravel Engineering:</strong> Developed robust web applications utilizing modern PHP, Laravel framework, and strict Object-Oriented Programming (OOP) principles.
                            </li>
                            <li>
                                <strong>Relational Database Modeling:</strong> Designed and maintained relational MySQL databases, enforcing strict 3NF normalization, foreign key constraints, and transactional integrity.
                            </li>
                            <li>
                                <strong>API Validation &amp; Testing:</strong> Rigorously validated backend logic, sanitized user inputs, and tested API endpoints using Postman to ensure reliable service delivery.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Experience 4: Freelance -->
                <div class="col-lg-6 mb-4 sr-right sr-d2">
                    <div class="experience-card h-100">
                        <div class="experience-card-header">
                            <div>
                                <h4 class="experience-company-title">Independent Freelance Client Projects</h4>
                                <span class="experience-role-badge text-warning" style="background: rgba(245, 158, 11, 0.15); border-color: rgba(245, 158, 11, 0.35);">
                                    <i class="fas fa-code-branch me-1"></i> Backend Developer
                                </span>
                            </div>
                            <div class="text-lg-end">
                                <span class="experience-meta-date d-block">October 2025 – December 2025</span>
                                <span class="experience-meta-location"><i class="fas fa-satellite text-primary me-1"></i> Remote Worldwide</span>
                            </div>
                        </div>

                        <ul class="experience-bullet-list list-unstyled mb-0">
                            <li>
                                <strong>Full-Stack E-Commerce &amp; Maintenance Platform:</strong> Built a production Laravel 11 platform combining dynamic e-commerce catalog with an automated maintenance ticket tracking system.
                            </li>
                            <li>
                                <strong>Payment Gateways &amp; Notifications:</strong> Integrated Stripe payment processing, guest checkout workflows, and automated email and database notification triggers.
                            </li>
                            <li>
                                <strong>Custom Admin Dashboards:</strong> Created intuitive administrative dashboards empowering clients to manage products, order fulfillment, and maintenance request statuses effortlessly.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-py section-services">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow sr"><i class="fas fa-cogs me-2"></i> Services &amp; Capabilities</span>
                <h2 class="section-main-title sr sr-d1">High-Impact <span class="gradient-text">Back-End Solutions</span></h2>
                <p class="section-subtitle">
                    Empowering enterprises and startups with resilient code, secure authentication, and seamless data architecture.
                </p>
            </div>

            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-lg-4 col-md-6 mb-4 sr-scale sr-d1">
                    <div class="service-glass-card h-100">
                        <div class="service-icon-box">
                            <i class="fab fa-laravel"></i>
                        </div>
                        <h4 class="service-card-title text-white">ERP &amp; SaaS Back-End Engineering</h4>
                        <p class="service-card-desc text-muted">
                            Architecting secure, modular, and multi-tenant web systems using Laravel. Implementing role-based access control (RBAC), queues, jobs, and clean MVC structure.
                        </p>
                        <div class="service-tags mt-auto pt-3">
                            <span class="badge-tag">Laravel (10-12)</span>
                            <span class="badge-tag">PHP (7-12)</span>
                            <span class="badge-tag">ERP Workflows</span>
                            <span class="badge-tag">RBAC &amp; Sanctum</span>
                        </div>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-lg-4 col-md-6 mb-4 sr-scale sr-d2">
                    <div class="service-glass-card h-100">
                        <div class="service-icon-box icon-cyan">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h4 class="service-card-title text-white">RESTful API Architecture &amp; Integration</h4>
                        <p class="service-card-desc text-muted">
                            Designing and implementing high-speed RESTful APIs. Full token authentication via Laravel Sanctum, structured JSON responses, error handling, and third-party API integrations.
                        </p>
                        <div class="service-tags mt-auto pt-3">
                            <span class="badge-tag">REST APIs</span>
                            <span class="badge-tag">Sanctum</span>
                            <span class="badge-tag">Postman</span>
                            <span class="badge-tag">Webhooks</span>
                        </div>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-lg-4 col-md-12 mb-4 sr-scale sr-d3">
                    <div class="service-glass-card h-100">
                        <div class="service-icon-box icon-emerald">
                            <i class="fas fa-database"></i>
                        </div>
                        <h4 class="service-card-title text-white">Database Design &amp; Query Optimization</h4>
                        <p class="service-card-desc text-muted">
                            Architecting normalized MySQL schemas, query indexing, data integrity, and Eloquent ORM performance tuning to eliminate N+1 bottlenecks and ensure lightning-fast transaction handling.
                        </p>
                        <div class="service-tags mt-auto pt-3">
                            <span class="badge-tag">MySQL</span>
                            <span class="badge-tag">Eager Loading</span>
                            <span class="badge-tag">Indexing</span>
                            <span class="badge-tag">Query Tuning</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Work With Me & Categorized Tech Stack Grid -->
    <section id="details" class="section-py section-details">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left: Why Work With Me -->
                <div class="col-lg-6 mb-5 mb-lg-0 sr-left">
                    <div class="details-text-wrapper pr-lg-4">
                        <span class="section-eyebrow"><i class="fas fa-handshake me-2"></i> Competitive Advantages</span>
                        <h2 class="section-main-title mb-4">Why Hire <span class="gradient-text">Mahmoud?</span></h2>
                        <p class="text-muted fs-5 mb-4">
                            I bring a disciplined engineering mindset combined with commercial awareness. Whether you are building a Saudi/GCC-focused SaaS or enterprise internal software, I deliver dependable results.
                        </p>

                        <div class="details-bullet-item d-flex align-items-start mb-3">
                            <div class="bullet-icon-wrap me-3">
                                <i class="fas fa-cubes text-primary"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1">Proven SaaS &amp; ERP Track Record</h6>
                                <p class="text-muted small mb-0">Hands-on experience architecting multi-branch salon SaaS (Shafrah App) and corporate ERPs (IBgates).</p>
                            </div>
                        </div>

                        <div class="details-bullet-item d-flex align-items-start mb-3">
                            <div class="bullet-icon-wrap me-3">
                                <i class="fas fa-shield-alt text-success"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1">Security &amp; Performance Mindset</h6>
                                <p class="text-muted small mb-0">Sanctum token security, CSRF protection, SQL injection prevention, and database query indexing.</p>
                            </div>
                        </div>

                        <div class="details-bullet-item d-flex align-items-start mb-4">
                            <div class="bullet-icon-wrap me-3">
                                <i class="fas fa-briefcase text-info"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1">Business Information Systems Degree</h6>
                                <p class="text-muted small mb-0">Graduated with <strong>Excellent grade</strong> in graduation project, bridging technical code with business ROI.</p>
                            </div>
                        </div>

                        <a href="https://wa.me/201004976135" target="_blank" class="btn-whatsapp-action">
                            <i class="fab fa-whatsapp fa-lg me-2"></i>
                            <span>Chat Directly with Mahmoud on WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Categorized Tech Stack Grid -->
                <div class="col-lg-6 sr-right">
                    <div class="tech-grid-wrapper">
                        <div class="tech-grid-header text-center mb-4">
                            <h4 class="text-white fw-bold mb-1">Core Tech Ecosystem</h4>
                            <p class="text-muted small mb-0">Technologies and tools powering my backend systems</p>
                        </div>

                        <div class="row g-3 justify-content-center">
                            <!-- Laravel -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fab fa-laravel text-danger fa-2x mb-2"></i>
                                    <span class="tech-stack-name">Laravel (10-12)</span>
                                </div>
                            </div>
                            <!-- PHP -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fab fa-php text-primary fa-2x mb-2"></i>
                                    <span class="tech-stack-name">PHP (7-12)</span>
                                </div>
                            </div>
                            <!-- MySQL -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-database text-info fa-2x mb-2"></i>
                                    <span class="tech-stack-name">MySQL</span>
                                </div>
                            </div>
                            <!-- REST APIs -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-network-wired text-success fa-2x mb-2"></i>
                                    <span class="tech-stack-name">RESTful APIs</span>
                                </div>
                            </div>
                            <!-- Sanctum & RBAC -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-shield-alt text-warning fa-2x mb-2"></i>
                                    <span class="tech-stack-name">Sanctum &amp; RBAC</span>
                                </div>
                            </div>
                            <!-- OOP & MVC -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-sitemap text-purple fa-2x mb-2"></i>
                                    <span class="tech-stack-name">OOP &amp; MVC</span>
                                </div>
                            </div>
                            <!-- Git -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fab fa-git-alt text-orange fa-2x mb-2"></i>
                                    <span class="tech-stack-name">Git</span>
                                </div>
                            </div>
                            <!-- GitHub -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fab fa-github text-white fa-2x mb-2"></i>
                                    <span class="tech-stack-name">GitHub</span>
                                </div>
                            </div>
                            <!-- Postman -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-rocket text-warning fa-2x mb-2"></i>
                                    <span class="tech-stack-name">Postman</span>
                                </div>
                            </div>
                            <!-- Query Optimization -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-tachometer-alt text-cyan fa-2x mb-2"></i>
                                    <span class="tech-stack-name">Optimization</span>
                                </div>
                            </div>
                            <!-- HTML/CSS/JS -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fab fa-js text-yellow fa-2x mb-2"></i>
                                    <span class="tech-stack-name">HTML/CSS/JS</span>
                                </div>
                            </div>
                            <!-- Terminal / CLI -->
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="tech-stack-card">
                                    <i class="fas fa-terminal text-success fa-2x mb-2"></i>
                                    <span class="tech-stack-name">Terminal / CLI</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section (from DB) -->
    <section id="tools" class="section-py section-skills">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow sr"><i class="fas fa-code me-2"></i> Verified Skills</span>
                <h2 class="section-main-title sr sr-d1">Technical <span class="gradient-text">Proficiencies</span></h2>
                <p class="section-subtitle">
                    Comprehensive overview of backend, database, and system technologies in my daily toolkit.
                </p>
            </div>

            <div class="row g-3">
                <?php $__currentLoopData = $tools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tool): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal3136399a9dc0a8d204f9073a7903f805 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3136399a9dc0a8d204f9073a7903f805 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tools','data' => ['tool' => $tool]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tools'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tool' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tool)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3136399a9dc0a8d204f9073a7903f805)): ?>
<?php $attributes = $__attributesOriginal3136399a9dc0a8d204f9073a7903f805; ?>
<?php unset($__attributesOriginal3136399a9dc0a8d204f9073a7903f805); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3136399a9dc0a8d204f9073a7903f805)): ?>
<?php $component = $__componentOriginal3136399a9dc0a8d204f9073a7903f805; ?>
<?php unset($__componentOriginal3136399a9dc0a8d204f9073a7903f805); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="section-py section-projects">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="section-eyebrow sr"><i class="fas fa-layer-group me-2"></i> Project Portfolio</span>
                    <h2 class="section-main-title sr sr-d1 mb-2">Featured <span class="gradient-text">Projects</span></h2>
                    <p class="section-subtitle mb-0">
                        Selected production systems, APIs, and commercial applications I have engineered.
                    </p>
                </div>
                <div class="mt-4 mt-md-0">
                    <a href="<?php echo e(route('all')); ?>" class="btn-glass">
                        <i class="fas fa-th-large me-2"></i> View All Archive (<?php echo e($projects->count()); ?>)
                    </a>
                </div>
            </div>

            <!-- Projects Grid -->
            <div class="row">
                <?php $__currentLoopData = $projects->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal10b746ef96f4e0d8a7981993158a89b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal10b746ef96f4e0d8a7981993158a89b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.projects','data' => ['project' => $project]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('projects'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['project' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal10b746ef96f4e0d8a7981993158a89b4)): ?>
<?php $attributes = $__attributesOriginal10b746ef96f4e0d8a7981993158a89b4; ?>
<?php unset($__attributesOriginal10b746ef96f4e0d8a7981993158a89b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal10b746ef96f4e0d8a7981993158a89b4)): ?>
<?php $component = $__componentOriginal10b746ef96f4e0d8a7981993158a89b4; ?>
<?php unset($__componentOriginal10b746ef96f4e0d8a7981993158a89b4); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($projects->count() > 6): ?>
                <div class="text-center mt-5">
                    <a href="<?php echo e(route('all')); ?>" class="btn-glow-primary">
                        <i class="fas fa-folder-open me-2"></i> Explore All <?php echo e($projects->count()); ?> Projects
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section-py section-testimonials">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow"><i class="fas fa-comment-dots me-2"></i> Testimonials</span>
                <h2 class="section-main-title">Feedback From <span class="gradient-text">Colleagues &amp; Partners</span></h2>
                <p class="section-subtitle">
                    Kind words from peers and project partners I have collaborated with during my journey.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Osama Gamal -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="testimonial-glass-card h-100">
                        <div class="testimonial-stars mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="testimonial-quote text-muted mb-4">
                            “Working with Mahmoud is smooth and inspiring — he communicates clearly, listens carefully to feedback, and always aims to elevate code quality, database efficiency, and system reliability.”
                        </p>
                        <div class="testimonial-author-meta d-flex align-items-center mt-auto">
                            <div class="author-avatar-initials avatar-blue me-3">OG</div>
                            <div>
                                <h6 class="author-name text-white mb-0">Osama Gamal</h6>
                                <span class="author-role text-muted small">Software Developer</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ahmed Hamed -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="testimonial-glass-card h-100">
                        <div class="testimonial-stars mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="testimonial-quote text-muted mb-4">
                            “Mahmoud pays strict attention to detail and writes clean, secure, and scalable code. He’s always eager to learn and implements best Laravel architectural practices passionately.”
                        </p>
                        <div class="testimonial-author-meta d-flex align-items-center mt-auto">
                            <div class="author-avatar-initials avatar-purple me-3">AH</div>
                            <div>
                                <h6 class="author-name text-white mb-0">Ahmed Hamed</h6>
                                <span class="author-role text-muted small">Project Partner</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Eman Mostafa -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="testimonial-glass-card h-100">
                        <div class="testimonial-stars mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="testimonial-quote text-muted mb-4">
                            “Mahmoud has a very positive mindset toward teamwork and continuous improvement. His focus and persistence make him a truly dependable backend developer for any engineering team.”
                        </p>
                        <div class="testimonial-author-meta d-flex align-items-center mt-auto">
                            <div class="author-avatar-initials avatar-emerald me-3">EM</div>
                            <div>
                                <h6 class="author-name text-white mb-0">Eman Mostafa</h6>
                                <span class="author-role text-muted small">Developer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motto Banner -->
            <div class="motto-banner-card mt-5 text-center">
                <i class="fas fa-rocket fa-2x text-primary mb-3"></i>
                <h4 class="text-white fw-bold mb-2">My Engineering Motto</h4>
                <p class="motto-text text-muted mb-0">
                    “Every project is a new step forward — I don’t aim for perfection from day one, I aim to learn, improve, and build something better each time.”
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-py section-contact">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow"><i class="fas fa-envelope-open-text me-2"></i> Direct Contact</span>
                <h2 class="section-main-title">Let's Build Something <span class="gradient-text">Exceptional</span></h2>
                <p class="section-subtitle">
                    Have an open engineering role, freelance project, or contract? Get in touch and I'll respond swiftly.
                </p>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Contact Direct Channels -->
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="contact-info-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="text-white fw-bold mb-4">Direct Channels</h4>

                            <!-- Email Item -->
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=mahmoud.backend.laravel@gmail.com" target="_blank" class="contact-channel-item d-flex align-items-center mb-3">
                                <div class="channel-icon-box icon-red me-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <span class="channel-label d-block text-muted small">Official Email</span>
                                    <strong class="channel-val text-white text-truncate d-block">mahmoud.backend.laravel@gmail.com</strong>
                                </div>
                            </a>

                            <!-- Phone & WhatsApp Item -->
                            <a href="https://wa.me/201004976135" target="_blank" class="contact-channel-item d-flex align-items-center mb-3">
                                <div class="channel-icon-box icon-emerald me-3">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div>
                                    <span class="channel-label d-block text-muted small">Phone &amp; WhatsApp</span>
                                    <strong class="channel-val text-white">+20 100 497 6135</strong>
                                </div>
                            </a>

                            <!-- LinkedIn Item -->
                            <a href="https://linkedin.com/in/mahmoud-ebrahim-dev" target="_blank" class="contact-channel-item d-flex align-items-center mb-3">
                                <div class="channel-icon-box icon-blue me-3">
                                    <i class="fab fa-linkedin-in"></i>
                                </div>
                                <div>
                                    <span class="channel-label d-block text-muted small">LinkedIn Profile</span>
                                    <strong class="channel-val text-white">linkedin.com/in/mahmoud-ebrahim-dev</strong>
                                </div>
                            </a>

                            <!-- GitHub Item -->
                            <a href="https://github.com/MahmoudEbrahimmm" target="_blank" class="contact-channel-item d-flex align-items-center mb-3">
                                <div class="channel-icon-box icon-dark me-3">
                                    <i class="fab fa-github"></i>
                                </div>
                                <div>
                                    <span class="channel-label d-block text-muted small">GitHub Repositories</span>
                                    <strong class="channel-val text-white">github.com/MahmoudEbrahimmm</strong>
                                </div>
                            </a>

                        </div>

                        <!-- Location & Military Exemption Badge -->
                        <div class="contact-location-pill mt-4 pt-3 border-top border-secondary-dark">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    <span class="text-muted">Based in <strong>Mansoura, Egypt</strong></span>
                                </div>
                                <div>
                                    <span class="badge-tag text-success"><i class="fas fa-check-circle me-1"></i> Final Exemption</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card">
                        <h4 class="text-white fw-bold mb-3">Send a Direct Message</h4>
                        <p class="text-muted small mb-4">Fill out the form below and I'll get back to you within 24 hours.</p>

                        <form id="contactForm" action="<?php echo e(route('dashboard.contacts.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="form-group mb-4">
                                <label class="custom-form-label" for="cname">
                                    <i class="fas fa-user me-2 text-primary"></i> Your Name / Company
                                </label>
                                <input type="text" class="custom-form-input" name="name" id="cname" placeholder="e.g. Hiring Manager / Client Name" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-form-label" for="cemail">
                                    <i class="fas fa-envelope me-2 text-primary"></i> Your Work Email
                                </label>
                                <input type="email" class="custom-form-input" name="email" id="cemail" placeholder="name@company.com" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-form-label" for="cmessage">
                                    <i class="fas fa-comment-alt me-2 text-primary"></i> Role Description or Project Requirements
                                </label>
                                <textarea class="custom-form-textarea" name="description" id="cmessage" rows="5" placeholder="Share details about the position, tech stack, or project scope..." required></textarea>
                            </div>

                            <button type="submit" class="btn-submit-contact w-100">
                                <i class="fas fa-paper-plane me-2"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/home.blade.php ENDPATH**/ ?>