<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mahmoud.dev') }} — تسجيل الدخول والحسابات</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('front/images/m1.jpg') }}">

    <!-- Google Fonts: Cairo & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #1892EA;
            --primary-hover: #1277bf;
            --bg-1: #071527;
            --bg-2: #0B2545;
            --text-heading: #FFFFFF;
            --text-muted: #A0B2C6;
        }

        body {
            font-family: 'Cairo', 'Outfit', sans-serif;
            background: linear-gradient(135deg, #071527 0%, #0B2545 100%) !important;
            color: #FFFFFF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 2rem 1rem;
        }

        /* Ambient Glow Circles */
        .ambient-glow {
            position: fixed;
            border-radius: 50%;
            filter: blur(130px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.35;
        }
        .ambient-glow-1 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(24, 146, 234, 0.35) 0%, transparent 70%);
            top: -100px;
            right: -100px;
        }
        .ambient-glow-2 {
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(24, 146, 234, 0.25) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
        }

        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
            margin: auto;
        }

        .auth-card {
            background: rgba(11, 37, 69, 0.8) !important;
            border: 1px solid rgba(24, 146, 234, 0.25) !important;
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(24, 146, 234, 0.1);
            padding: 2.5rem 2.25rem;
            color: #FFFFFF;
        }

        .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none !important;
            margin-bottom: 1.5rem;
        }

        .brand-terminal-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(24, 146, 234, 0.2);
            border: 1px solid rgba(24, 146, 234, 0.5);
            border-radius: 10px;
            font-family: monospace;
            font-size: 1rem;
            font-weight: 700;
            color: #1892EA;
        }

        .brand-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #FFFFFF;
        }

        .brand-highlight {
            color: #1892EA;
        }

        .form-label {
            font-size: 0.88rem;
            font-weight: 600;
            color: #FFFFFF;
            margin-bottom: 0.4rem;
        }

        .form-control {
            background-color: rgba(7, 21, 39, 0.85) !important;
            border: 1px solid rgba(24, 146, 234, 0.25) !important;
            color: #FFFFFF !important;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.25s ease;
        }

        .form-control:focus {
            border-color: #1892EA !important;
            box-shadow: 0 0 0 3px rgba(24, 146, 234, 0.3) !important;
            background-color: rgba(7, 21, 39, 0.98) !important;
        }

        .form-control::placeholder {
            color: #64748b !important;
            font-size: 0.88rem;
        }

        .input-group-text {
            background-color: rgba(7, 21, 39, 0.9) !important;
            border: 1px solid rgba(24, 146, 234, 0.25) !important;
            color: #1892EA !important;
            border-radius: 12px;
        }

        .btn-auth-primary {
            background: #1892EA !important;
            border: 1px solid #1892EA !important;
            color: #FFFFFF !important;
            font-weight: 700;
            font-size: 1rem;
            padding: 0.8rem 1.5rem;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(24, 146, 234, 0.4);
            transition: all 0.25s ease;
            width: 100%;
        }

        .btn-auth-primary:hover {
            background: #1277bf !important;
            border-color: #1277bf !important;
            box-shadow: 0 8px 25px rgba(24, 146, 234, 0.6);
            transform: translateY(-2px);
            color: #FFFFFF !important;
        }

        .btn-auth-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .auth-link {
            color: #1892EA;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .auth-link:hover {
            color: #56b6fc;
            text-decoration: underline;
        }

        .text-dim {
            color: #A0B2C6;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>
    <!-- Ambient Background Lighting -->
    <div class="ambient-glow ambient-glow-1"></div>
    <div class="ambient-glow ambient-glow-2"></div>

    <div class="auth-container">
        <!-- Brand Header -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="brand-logo-wrap">
                <span class="brand-terminal-badge">&lt;/&gt;</span>
                <span class="brand-title">Mahmoud<span class="brand-highlight">.dev</span></span>
            </a>
        </div>

        <!-- Auth Card Slot -->
        <div class="auth-card">
            {{ $slot }}
        </div>

        <!-- Back to Home Link -->
        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="auth-link small text-muted">
                <i class="fas fa-arrow-right me-1"></i> العودة إلى الصفحة الرئيسية للبورتفوليو
            </a>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global Double-Submit & Race Condition Preventer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const forms = document.querySelectorAll('form');
            forms.forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        // Avoid blocking if form validation fails
                        if (form.checkValidity && !form.checkValidity()) {
                            return;
                        }
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> جاري التحميل...';
                    }
                });
            });
        });
    </script>
</body>
</html>
