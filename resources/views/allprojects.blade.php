@extends('layouts.front') @section('content')
    <section id="all-projects" class="py-5">
        <div class="container"> <!-- Header -->
            <div class="text-center mb-5 mt-5 pt-3">
                <h1 class="fw-bold mb-3">All Projects</h1>
                <p class="text-muted fs-5"> Explore all my completed projects — from simple apps to full Laravel systems.
                </p>
                <div class="mx-auto" style="max-width:400px;"> <input type="text" id="searchInput"
                        class="form-control form-control-lg text-center shadow-sm" placeholder="🔍 Search projects..."
                        onkeyup="filterProjects()"> </div>
            </div> <!-- Projects Grid -->
            <div id="projectsGrid" class="row">
                @foreach ($projects as $project)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4 project-card">
                        <div class="card h-100 shadow-sm border-0 bg-card"> <a href="{{ $project->link }}" target="_blank">
                                <img class="card-img-top img-fluid rounded-top"
                                    src="{{ asset($project->image) }}"  alt="{{ $project->name }}"
                                    style="height:220px; object-fit:cover;"> </a>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-3 fw-bold project-title"> {{ $project->name }} </h5>
                                <p class="card-text text-muted mb-3"
                                    style="display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                                    {{ $project->description }} </p> <a href="{{ $project->link }}" target="_blank"
                                    class="btn btn-outline-primary mt-auto rounded-pill shadow-sm"> <i
                                        class="fas fa-external-link-alt me-2"></i> View Project </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> <!-- Back To Top --> <button id="backToTop" class="btn btn-success rounded-circle shadow-lg"
        title="Back to Top"> <i class="fas fa-arrow-up"></i> </button> <!-- JS -->
    <script>
        function filterProjects() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const cards = document.getElementsByClassName("project-card");
            for (let card of cards) {
                let title = card.querySelector(".project-title").textContent.toLowerCase();
                card.style.display = title.includes(input) ? "block" : "none";
            }
        }
        document.addEventListener("DOMContentLoaded", () => {
            const topBtn = document.getElementById("backToTop");
            window.addEventListener("scroll", () => {
                topBtn.style.display = window.scrollY > 400 ? "block" : "none";
            });
            topBtn.addEventListener("click", () => window.scrollTo({
                top: 0,
                behavior: "smooth"
            }));
        });
    </script> <!-- STYLE -->
    <style>
        body {
            background: var(--bg);
            color: var(--text);
            transition: background .3s, color .3s;
            font-family: 'Inter', sans-serif;
        }

        .bg-card {
            background: var(--card);
            transition: background .3s, box-shadow .3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        #searchInput {
            background: var(--surface);
            color: var(--text);
            border: 1px solid #ccc;
            transition: all .3s ease;
        }

        #searchInput:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.2);
        }

        .project-title {
            color: var(--text);
        }

        .text-muted {
            color: var(--muted) !important;
        }

        #backToTop {
            position: fixed;
            bottom: 25px;
            right: 25px;
            display: none;
            z-index: 9999;
            width: 48px;
            height: 48px;
            background: var(--primary);
            color: #fff;
            border: none;
            font-size: 18px;
            transition: opacity .3s, transform .3s;
        }

        #backToTop:hover {
            transform: translateY(-4px);
            opacity: .9;
        }
    </style>
@endsection
