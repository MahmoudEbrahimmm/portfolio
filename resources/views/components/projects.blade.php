@php
    $name = $project->name;
    $desc = $project->description;
    
    // Auto detect tags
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
    if (str_contains(strtolower($name . ' ' . $desc), 'stripe') || str_contains(strtolower($name . ' ' . $desc), 'cart')) {
        $tags[] = 'E-Commerce';
    }
    if (str_contains(strtolower($name . ' ' . $desc), 'crud')) {
        $tags[] = 'CRUD System';
    }
    
    if (empty($tags)) {
        $tags = ['Back-End', 'Web App'];
    }
    
    $tags = array_slice(array_unique($tags), 0, 3);
    
    // Image handling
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

<div class="col-lg-4 col-md-6 col-sm-12 mb-4 project-item-card">
    <div class="project-glass-card h-100 d-flex flex-column">
        <!-- Project Image Preview -->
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
            <div class="project-badge-corner">
                <span class="badge-featured"><i class="fas fa-bolt text-warning me-1"></i> Featured</span>
            </div>
        </div>

        <!-- Project Info -->
        <div class="project-card-body d-flex flex-column flex-grow-1">
            <!-- Tech Stack Tags -->
            <div class="project-tags mb-3">
                @foreach($tags as $tag)
                    <span class="project-tag-pill">{{ $tag }}</span>
                @endforeach
            </div>

            <!-- Title -->
            <h5 class="project-title mb-2">
                @if($project->link)
                    <a href="{{ $project->link }}" target="_blank" class="project-title-link">
                        {{ $project->name }}
                    </a>
                @else
                    {{ $project->name }}
                @endif
            </h5>

            <!-- Description -->
            <p class="project-description mb-4">
                {{ $project->description }}
            </p>

            <!-- Action Button -->
            <div class="project-footer mt-auto pt-3 border-top border-secondary-dark">
                @if($project->link)
                    <a href="{{ $project->link }}" target="_blank" class="btn-project-cta w-100">
                        <span>View Project Details</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                @else
                    <button class="btn-project-cta w-100 disabled" disabled>
                        <span>Internal Project</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
