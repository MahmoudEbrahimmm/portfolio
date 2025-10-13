<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
    <div class="card h-100 shadow-sm border-0">
        <a href="#">
            <img class="card-img-top img-fluid rounded-top"
                 src="{{ asset('storage/' . $project->image) }}"
                 alt="{{ $project->name }}">
        </a>
        <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-3 text-dark fw-bold">
                {{ $project->name }}
            </h5>
            <p class="card-text text-muted mb-3" 
               style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                {{ $project->description }}
            </p>
            
            <a href="{{ $project->link }}" target="_blank" 
               class="btn btn-outline-primary mt-auto rounded-pill shadow-sm">
                <i class="fas fa-external-link-alt me-2"></i> View Project
            </a>
        </div>
    </div>
</div>

