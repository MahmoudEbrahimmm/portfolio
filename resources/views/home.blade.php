@extends('layouts.front')
@section('content')
    <!-- Header -->
    <header id="header" class="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="text-container">
                        @if (session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif
                        <h2 class="text-white">
                            Welcome <br>
                            I'm <span class="fw-bold">Mahmoud Ebrahim</span><br>
                            a <strong>Back-End Laravel Developer</strong>
                        </h2>
                        <p class="p-large text-light">
                            I build smart, powerful, and secure systems that support business success,
                            with a focus on quality and scalability.
                        </p>

                        <a class="btn-solid-lg page-scroll" href="#about">Learn More About Me</a>
                        <a class="btn-outline-lg page-scroll" href="#contact">
                            <i class="fas fa-user"></i> Contact Me
                        </a>
<<<<<<< HEAD
                        <a class="btn-outline-lg page-scroll" href="{{ asset('cv/Mahmoud_Ebrahim_Backend_Laravel.pdf') }}"
                            download>
                            <i class="fas fa-file-download"></i> تحميل السيرة الذاتية
=======
                        <a class="btn-outline-lg page-scroll" href="{{ asset('cv/Mohamoud Ebrahim Backend.pdf') }}"
                            download>
                            <i class="fas fa-file-download"></i>
                            Download CV
>>>>>>> 8ae7967 (Updated)
                        </a>


                    </div> <!-- end of text-container -->
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </header> <!-- end of header -->
    <!-- end of header -->



    <!-- About -->
    <div id="about" class="basic-1 bg-gray py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">About Me</h2>
                <p class="text-muted">Learn about my experience, projects, and journey in software development</p>
            </div>

            <div class="row text-end flex-row-reverse g-4">
                <!-- Bio -->
                <div class="col-lg-4">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100 card-hover">
                        <p>
                            Graduate of <strong>BIS 2025</strong><br>
                            <strong>Back-End</strong> Developer specialized in
                            <span class="fw-bold text-primary">Laravel</span> and
                            <strong>PHP</strong><br>
                            with practical experience in building systems and managing databases using
                            <strong>MySQL</strong>.
                        </p>
                        <p>
                            I’m passionate about transforming ideas into complete software solutions
                            and always strive to build systems that are
                            <span class="fw-bold text-primary">powerful</span>,
                            <span class="fw-bold text-primary">secure</span>, and
                            <span class="fw-bold text-primary">scalable</span>.
                        </p>
                        <p>
                            I believe programming is not just about writing <span class="fw-bold">code</span>,
                            but a way to make a difference and achieve success for individuals and businesses.
                        </p>
                    </div>
                </div>

                <!-- Experience / Projects -->
                <div class="col-lg-4">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100 card-hover">
                        <h6 class="fw-bold text-primary mb-3">Completed Projects</h6>
                        <p>
                            Developed educational and service-based web systems.<br>
                            Built e-commerce platforms with authentication and dashboards.<br>
                            Designed RESTful APIs integrated with front-end apps.<br>
                            Focused on performance optimization and database design.
                        </p>
                    </div>
                </div>

                <!-- Education -->
                <div class="col-lg-4">
                    <div class="p-4 bg-white rounded-3 shadow-sm h-100 card-hover">
                        <h6 class="fw-bold text-primary mb-3">Education</h6>
                        <p>
                            <strong>Bachelor in Business Information Systems (BIS)</strong> - Delta , 2025.<br>
                            Focused on software development, system analysis, and IT strategy.
                        </p>
                        <hr>
                        <h6 class="fw-bold text-primary mt-3">Diplomas</h6>

                        <p class="mb-2">
                            <strong>T-Square Front-End Diploma</strong><br>
                            HTML, CSS, JavaScript, Bootstrap, React, AJAX, JSON.<br>
                            Completed on <strong>30 / 03 / 2024</strong>.
                        </p>

                        <p>
                            <strong>T-Square Back-End Diploma</strong><br>
                            PHP, OOP, MySQL, CRUD, MVC, Laravel.<br>
                            Completed on <strong>20 / 10 / 2024</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Extra CSS -->
    <style>
        .card-hover {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .card-hover:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
    </style>

    <!-- Services -->
    <div id="services" class="basic-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="h2-heading">My Services</h2>
                    <p class="p-heading">
                        As a passionate junior backend developer with one year of experience,
                        I’m focused on building practical and efficient web solutions.
                        I help startups and individuals bring their ideas to life through
                        clean code and reliable systems.
                    </p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="text-box">
                        <i class="fas fa-database"></i>
                        <h4>BACKEND DEVELOPMENT</h4>
                        <p>
                            I build backend systems using Laravel and PHP to create secure,
                            scalable, and well-structured APIs and web applications.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="text-box">
                        <i class="fas fa-laptop-code"></i>
                        <h4>WEB DEVELOPMENT</h4>
                        <p>
                            I can turn designs into working websites using HTML, CSS,
                            JavaScript, and Bootstrap — ensuring clean UI and smooth user experience.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="text-box">
                        <i class="fas fa-cogs"></i>
                        <h4>API INTEGRATION</h4>
                        <p>
                            I develop and integrate RESTful APIs to connect systems and
                            enable smooth communication between frontend and backend applications.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of services -->

    <!-- Details -->
    <div class="split bg-gradient-to-r from-gray-900 via-gray-850 to-gray-800 text-white py-5">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side: Text -->
                <div class="col-lg-6 col-md-12 mb-5 mb-lg-0">
                    <div class="text-container px-3">
                        <h2 class="mb-4 fw-bold">Why Work With Me</h2>
                        <p class="mb-4 fs-5">
                            I’m a motivated <strong>Junior Backend Developer</strong> with a strong focus on
                            building reliable, clean, and scalable web applications using <strong>Laravel</strong> and
                            <strong>PHP</strong>.
                            I love learning, problem-solving, and delivering real results for every project I work on.
                        </p>

                        <h5 class="mt-4 text-info">MY TOOLS</h5>
                        <p class="fs-6">
                            I use <strong>VS Code</strong>, <strong>Postman</strong>, <strong>GitHub</strong>, and
                            <strong>Laragon</strong> daily
                            to develop, test, and deploy high-quality backend systems efficiently.
                        </p>

                        <h5 class="mt-4 text-info">DEVELOPMENT SKILLS</h5>
                        <p class="fs-6">
                            My main stack includes <strong>Laravel</strong>, <strong>PHP</strong>, and
                            <strong>MySQL</strong>.
                            I also work with <strong>HTML</strong>, <strong>CSS</strong>, <strong>JavaScript</strong>,
                            and <strong>Bootstrap</strong> to create simple and responsive interfaces.
                        </p>

                        <div class="mt-5">
                            <a href="https://wa.me/201004976135" target="_blank"
                                class="d-inline-flex align-items-center justify-content-center px-4 py-2 fw-bold rounded-pill text-decoration-none shadow-sm whatsapp-btn">
                                <i class="fab fa-whatsapp fa-lg me-2 mx-1"></i>
                                Let's Work Together
                            </a>

                            <style>
                                .whatsapp-btn {
                                    color: #198754;
                                    border: 2px solid #198754;
                                    background: transparent;
                                    transition: all 0.3s ease;
                                }

                                .whatsapp-btn i {
                                    color: #198754;
                                    transition: color 0.3s ease;
                                }

                                .whatsapp-btn:hover {
                                    background: #198754;
                                    color: #fff;
                                    transform: translateY(-2px);
                                    box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
                                }

                                .whatsapp-btn:hover i {
                                    color: #fff;
                                }
                            </style>


                        </div>
                    </div>
                </div>




                <!-- Right Side: Professional Skill Icons Grid -->
                <div class="col-lg-6 col-md-12">
                    <div class="icons-container text-center">
                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">

                            <div class="icon-box">
                                <i class="fab fa-laravel fa-3x" style="color:#ff2d20;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-php fa-3x" style="color:#777bb4;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-database fa-3x" style="color:#00758f;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-html5 fa-3x" style="color:#e34c26;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-css3-alt fa-3x" style="color:#1572B6;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-js fa-3x" style="color:#f7df1e;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-bootstrap fa-3x" style="color:#7952b3;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-git-alt fa-3x" style="color:#f34f29;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fab fa-github fa-3x" style="color:#000;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-network-wired fa-3x" style="color:#4caf50;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-cloud fa-3x" style="color:#00bcd4;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-terminal fa-3x" style="color:#00e676;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-project-diagram fa-3x" style="color:#9c27b0;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-shield-alt fa-3x" style="color:#ff9800;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>

                            <div class="icon-box">
                                <i class="fas fa-server fa-3x" style="color:#607d8b;"></i>
                                <p class="mt-2 mb-0 small"></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Custom Styling -->
    <style>
        .icon-box {
            width: 100px;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .icon-box:hover {
            transform: translateY(-5px) scale(1.1);
            opacity: 0.9;
        }

        .icon-box p {
            color: #ccc;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .icon-box {
                width: 80px;
            }

            .icon-box i {
                font-size: 2.2rem;
            }
        }
    </style>
    <!-- end of details -->




    <!-- Skills -->
    <div id="tools" class="basic-2 py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12 text-center">
                    <h2 class="h2-heading fw-bold mb-3 position-relative d-inline-block">
                        Skills
                        <span class="d-block mx-auto mt-2"
                            style="width: 60px; height: 3px; background: linear-gradient(90deg, #00b09b, #96c93d); border-radius: 10px;">
                        </span>
                    </h2>
                    <p class="p-heading text-muted lh-lg fs-5">
                        Throughout my journey as a <span class="fw-bold en text-dark">Back-End</span> developer,
                        I have focused on learning essential tools and technologies to build
                        <span class="fw-bold text-success">powerful</span>,
                        <span class="fw-bold text-primary">secure</span>, and
                        <span class="fw-bold text-info">scalable</span> systems.
                    </p>
                </div>
            </div>

            <div class="row g-3">
                @foreach ($tools as $tool)
                    <x-tools :tool="$tool" />
                @endforeach

            </div><!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of basic-2 -->
    <!-- end of services -->




    <!-- Projects -->
    <div id="projects" class="basic-3 py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12 text-center">
                    <h2 class="h2-heading fw-bold mb-3 position-relative d-inline-block">
                        Completed Projects
                        <span class="d-block mx-auto mt-2"
                            style="width: 70px; height: 3px; background: linear-gradient(90deg, #00b09b, #96c93d); border-radius: 10px;">
                        </span>
                    </h2>
                    <p class="p-heading text-muted lh-lg fs-5">
                        Here are some of my notable projects, from simple showcase sites to advanced web systems.
                    </p>
                </div>
            </div>


<<<<<<< HEAD
    <!-- Works -->
    <div class="basic-4">
        <div class="container" id="projects">
            <div class="row">
                @foreach ($projects as $project)
                    <x-projects :project="$project" />
                @endforeach


            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of basic-4 -->
    <!-- end of works -->


            <!-- Section Divider -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <hr class="section-divider">
                    </div> <!-- end of col -->
                </div> <!-- end of row -->
            </div> <!-- end of container -->
            <!-- end of section divider -->

            <!-- Divider -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <hr class="section-divider">
                    </div>
                </div>
            </div>

            <!-- Testimonials (Light Mode) -->
            <div class="cards-1 py-5 bg-gradient-to-r from-gray-100 via-white to-gray-100 text-dark" id="testimonials">
                <div class="container">

                    <div class="row text-center mb-5">
                        <div class="col-lg-12">
                            <h2 class="h2-heading fw-bold text-dark">Feedback From My Colleagues</h2>
                            <p class="text-muted">
                                A few kind words from people I’ve worked and learned with during my journey as a backend
                                developer.
                            </p>
                        </div>
                    </div>

                    <div class="row justify-content-center">

                        <!-- Osama Gamal -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm bg-white h-100 rounded-4">
                                <div class="card-body p-4 text-center">
                                    <i class="fas fa-user-friends fa-2x text-primary mb-3"></i>
                                    <h5 class="fw-bold mb-3 text-primary">Team Collaboration</h5>
                                    <p class="fst-italic text-secondary">
                                        “Working with Mahmoud is smooth and inspiring — he communicates clearly,
                                        listens carefully to feedback, and always aims to improve the project.”
                                    </p>
                                    <div class="mt-4 text-muted small">
                                        — Osama Gamal, Software Developer
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ahmed Hamed -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm bg-white h-100 rounded-4">
                                <div class="card-body p-4 text-center">
                                    <i class="fas fa-code fa-2x text-info mb-3"></i>
                                    <h5 class="fw-bold mb-3 text-info">Technical Mindset</h5>
                                    <p class="fst-italic text-secondary">
                                        “Mahmoud pays attention to details and writes clean, secure, and scalable code.
                                        He’s eager to learn and always applies best practices in his Laravel projects.”
                                    </p>
                                    <div class="mt-4 text-muted small">
                                        — Ahmed Hamed, Project Partner
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Eman Mostafa -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm bg-white h-100 rounded-4">
                                <div class="card-body p-4 text-center">
                                    <i class="fas fa-handshake fa-2x text-success mb-3"></i>
                                    <h5 class="fw-bold mb-3 text-success">Professional Growth</h5>
                                    <p class="fst-italic text-secondary">
                                        “Mahmoud has a positive attitude toward teamwork and continuous learning.
                                        His consistency and focus make him a valuable backend developer.”
                                    </p>
                                    <div class="mt-4 text-muted small">
                                        — Eman Mostafa, Developer
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Divider -->
                    <hr class="border-secondary my-5 opacity-50">

                    <!-- Developer Motto -->
                    <div class="row text-center justify-content-center">
                        <div class="col-lg-8">
                            <i class="fas fa-rocket fa-2x text-success mb-3"></i>
                            <h4 class="fw-bold text-success mb-3">My Developer Motto</h4>
                            <p class="fst-italic text-muted">
                                “Every project is a new step forward — I don’t aim for perfection from day one,
                                I aim to learn, improve, and build something better each time.”
                            </p>
                        </div>
                    </div>

                </div>
            </div>
            <!-- end of testimonials -->



            <!-- Contact -->
            <div id="contact" class="form-1 bg-gray py-5">
                <div class="container">
                    <section class="text-center mb-5">
                        <h2 class="fw-bold mb-3 position-relative d-inline-block">
                            Contact Methods
                            <span class="d-block mx-auto mt-2"
                                style="width:60px; height:3px; background:linear-gradient(90deg,#00b09b,#96c93d); border-radius:10px;">
                            </span>
                        </h2>
                        <p class="text-muted mb-4 fs-5 lh-lg">
                            For any online project, feel free to contact me.<br>
                            The fastest way to reach me is by email:
                        </p>
                        <a class="d-inline-block px-4 py-2 fw-bold rounded-pill text-decoration-none shadow-sm"
                            href="https://mail.google.com/mail/?view=cm&fs=1&to=mahmoud.backend.laravel@gmail.com" target="_blank"
                            style=" color:#198754; border:2px solid #198754; background:transparent; transition:all 0.3s ease;"
                            onmouseover="this.style.background='#198754'; this.style.color='#fff';"
                            onmouseout="this.style.background='transparent'; this.style.color='#198754';">
                            <i class="fas fa-envelope me-2"></i> mahmoud.backend.laravel@gmail.com
                        </a>

                    </section>


                    <div class="row">
                        <div class="col-lg-12">

                            <!-- Contact Form -->
                            <form id="contactForm" action="{{ route('dashboard.contacts.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <input type="text" class="form-control-input" name="name" id="cname"
                                        required>
                                    <label class="label-control" for="cname">Name</label>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control-input" name="email" id="cemail"
                                        required>
                                    <label class="label-control" for="cemail">E-mail</label>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control-textarea" name="description" id="cmessage" required></textarea>
                                    <label class="label-control" for="cmessage">Message</label>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="form-control-submit-button">Send</button>
                                </div>
                            </form>
                            <!-- end of contact form -->

                        </div> <!-- end of col -->
                    </div> <!-- end of row -->
                </div> <!-- end of container -->
            </div> <!-- end of form-1 -->
            <!-- end of contact -->
        @endsection
