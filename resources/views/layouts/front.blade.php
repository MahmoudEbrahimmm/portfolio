<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta Description -->
    <meta name="description"
        content="Mahmoud Ebrahim Portfolio - PHP & Laravel Back-End Developer. Explore my projects, skills, and professional experience.">
    <meta name="author" content="Mahmoud Ebrahim">

    <!-- Open Graph -->
    <meta property="og:site_name" content="Mahmoud Ebrahim Portfolio" />
    <meta property="og:site" content="https://mahmoudebrahim.dev" />
    <meta property="og:title" content="Mahmoud Ebrahim | Backend Developer" />
    <meta property="og:description"
        content="I'm Mahmoud Ebrahim, a Back-End Developer specialized in PHP & Laravel. This is my personal website showcasing my work and experience." />
    <meta property="og:image" content="https://mahmoudebrahim.dev/images/preview.png" />
    <meta property="og:url" content="https://mahmoudebrahim.dev" />

    <!-- Twitter -->
    <meta name="twitter:title" content="Mahmoud Ebrahim | Backend Developer">
    <meta name="twitter:description" content="Mahmoud Ebrahim - PHP & Laravel Back-End Developer. Explore my projects and skills here.">
    <meta name="twitter:image" content="https://mahmoudebrahim.dev/images/preview.png">

    <title>Mahmoud-Ebrahim</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@600&display=swap"
        rel="stylesheet">
    <link href="{{ asset('front/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('front/css/fontawesome-all.css') }}" rel="stylesheet">
    <link href="{{ asset('front/css/styles.css') }}" rel="stylesheet">

    <link rel="icon" href="{{ asset('front/images/صورتي خلفيه بيضه.jpg') }}">
</head>

<body data-spy="scroll" data-target=".fixed-top">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-dark">
        <div class="container">
            <!-- Brand -->
    <li class="nav-item">
         <a class="nav-link page-scroll" href="#about">Mahmoud-Ebrahim</a>
      </li>
    

            <!-- Toggler -->
            <button class="navbar-toggler p-0 border-0" type="button" data-toggle="offcanvas">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="navbar-collapse offcanvas-collapse" id="navbarsExampleDefault">
                <ul class="navbar-nav ml-auto">

                    <!-- Admin Dashboard Link -->
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="{{ route('dashboard.index') }}">
                                Dashboard <span class="sr-only">(current)</span>
                            </a>
                        </li>
                    @endif

                    <!-- Main Navigation Links -->
                    <li class="nav-item">
                        <a class="nav-link">{{ Auth::user()->name ?? '' }}</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#header">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#tools">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="{{ route('all') }}">ALL</a>
                    </li>

                    <!-- Authentication Dropdown -->
                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">Account</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown01">
                            <a class="dropdown-item page-scroll" href="{{ route('login') }}">Login</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item page-scroll" href="{{ route('register') }}">Register</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item page-scroll">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>

                <span class="fa-stack">
                    <a href="https://www.linkedin.com/in/mahmoud-ebrahim-347057277" target="_blank">
                        <i class="fas fa-circle fa-stack-2x"></i>
                        <i class="fab fa-linkedin-in fa-stack-1x"></i>
                    </a>
                </span>

                <span class="fa-stack">
                    <a href="https://github.com/MahmoudEbrahimmm" target="_blank">
                        <i class="fas fa-circle fa-stack-2x"></i>
                        <i class="fab fa-github fa-stack-1x"></i>
                    </a>
                </span>

                <!-- Flash Messages -->
                
            </div> <!-- end of container -->
    </nav>
    <!-- end of navigation -->

    <!-- Main Content -->
    @yield('content')

 <!-- Footer -->
    <footer class="footer">
        <div class="social-container">
            <span class="fa-stack">
                <a href="https://www.facebook.com/mahmoud.ebrahim.563549" target="_blank">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fab fa-facebook-f fa-stack-1x text-white"></i>
                </a>
            </span>
            <span class="fa-stack">
                <a href="https://www.linkedin.com/in/mahmoud-ebrahim-347057277" target="_blank">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fab fa-linkedin-in fa-stack-1x text-white"></i>
                </a>
            </span>
            <span class="fa-stack">
                <a href="https://wa.me/201004976135" target="_blank">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fab fa-whatsapp fa-stack-1x text-white"></i>
                </a>
            </span>
            <span class="fa-stack">
                <a href="https://github.com/MahmoudEbrahimmm" target="_blank">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fab fa-github fa-stack-1x text-white"></i>
                </a>
            </span>
        </div>
        <p class="mb-0">Follow me for more updates and Laravel projects</p>
    </footer>

    <!-- Copyright -->
    <div class="copyright">
        <p class="mb-0">&copy; 2025 <a href="#">Mahmoud-Ebrahim</a> | All Rights Reserved</p>
    </div>

    
    <!-- Scripts -->
    <script src="{{ asset('front/js/jquery.min.js') }}"></script>
    <script src="{{ asset('front/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('front/js/scripts.js') }}"></script>
</body>
</html>
