@extends('layouts.front')

@section('content')
    <section id="all-projects" class="all-projects-page section-py">
        <div class="container">
            <!-- Breadcrumbs / Back button -->
            <div class="mb-4 pt-3">
                <a href="{{ route('home') }}" class="btn-glass btn-sm">
                    <i class="fas fa-arrow-left me-2"></i> Back to Homepage
                </a>
            </div>

            <!-- Page Header -->
            <div class="text-center mb-5">
                <span class="section-eyebrow"><i class="fas fa-th-large me-2"></i> Full Archive</span>
                <h1 class="section-main-title">All Completed <span class="gradient-text">Projects</span></h1>
                <p class="section-subtitle">
                    Explore the complete catalog of Laravel systems, APIs, and web applications I have built.
                </p>

                <!-- Search Input Bar -->
                <div class="search-box-wrapper mx-auto mt-4">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput"
                               class="search-projects-input"
                               placeholder="Search by title, technology (e.g. Laravel, API, MySQL)..."
                               onkeyup="filterProjects()">
                    </div>
                </div>
            </div>

            <!-- Projects Grid -->
            <div id="projectsGrid" class="row">
                @forelse ($projects as $project)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4 project-card-item">
                        @php
                            $name = $project->name;
                            $desc = $project->description;
                            $tags = [];
                            if (preg_match('/Laravel\s*\d*/i', $name, $matches)) {
                                $tags[] = $matches[0];
                            } elseif (str_contains(strtolower($name), 'laravel')) {
                                $tags[] = 'Laravel';
                            }
                            if (str_contains(strtolower($name), 'native')) {
                                $tags[] = 'PHP Native';
                            } elseif (str_contains(strtolower($name), 'php')) {
                                $tags[] = 'PHP';
                            }
                            if (str_contains(strtolower($name . ' ' . $desc), 'mysql')) {
                                $tags[] = 'MySQL';
                            }
                            if (str_contains(strtolower($name . ' ' . $desc), 'api')) {
                                $tags[] = 'REST API';
                            }
                            if (empty($tags)) {
                                $tags = ['Back-End', 'Web App'];
                            }
                            $tags = array_slice(array_unique($tags), 0, 3);

                            $imageSrc = '';
                            if (!empty($project->image)) {
                                if (str_starts_with($project->image, 'http')) {
                                    $imageSrc = $project->image;
                                } elseif (file_exists(public_path($project->image))) {
                                    $imageSrc = asset($project->image);
                                } elseif (file_exists(public_path('storage/' . $project->image))) {
                                    $imageSrc = asset('storage/' . $project->image);
                                } else {
                                    $imageSrc = asset($project->image);
                                }
                            } else {
                                $imageSrc = asset('front/images/porto.jpg');
                            }
                        @endphp

                        <div class="project-glass-card h-100 d-flex flex-column">
                            <div class="project-img-wrapper">
                                <img class="project-img"
                                     src="{{ $imageSrc }}"
                                     alt="{{ $project->name }}"
                                     width="400"
                                     height="220"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.onerror=null; this.src='{{ asset('front/images/porto.jpg') }}';">
                                <div class="project-img-overlay">
                                    @if($project->link)
                                        <a href="{{ $project->link }}" target="_blank" class="project-quick-view-btn" title="Open Project Link">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="project-card-body d-flex flex-column flex-grow-1">
                                <div class="project-tags mb-3">
                                    @foreach($tags as $tag)
                                        <span class="project-tag-pill">{{ $tag }}</span>
                                    @endforeach
                                </div>

                                <h5 class="project-title mb-2">
                                    @if($project->link)
                                        <a href="{{ $project->link }}" target="_blank" class="project-title-link">
                                            {{ $project->name }}
                                        </a>
                                    @else
                                        {{ $project->name }}
                                    @endif
                                </h5>

                                <p class="project-description mb-4">
                                    {{ $project->description }}
                                </p>

                                <div class="project-footer mt-auto pt-3 border-top border-secondary-dark">
                                    @if($project->link)
                                        <a href="{{ $project->link }}" target="_blank" class="btn-project-cta w-100">
                                            <span>View Source / Demo</span>
                                            <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    @else
                                        <button class="btn-project-cta w-100 disabled" disabled>
                                            <span>Private Repository</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h4 class="text-white">No Projects Found</h4>
                        <p class="text-muted">No projects currently available in this list.</p>
                    </div>
                @endforelse
            </div>

            <!-- Custom Dark Pagination -->
            <div class="d-flex justify-content-center">
                {{ $projects->links('vendor.pagination.dark') }}
            </div>
        </div>
    </section>

    <!-- Search Filtering Script -->
    <script>
        function filterProjects() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const cards = document.getElementsByClassName("project-card-item");
            for (let card of cards) {
                let text = card.textContent.toLowerCase();
                card.style.display = text.includes(input) ? "block" : "none";
            }
        }
    </script>
@endsection
