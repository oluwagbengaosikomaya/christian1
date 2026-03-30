@extends('layouts.app')

@section('title', 'Our Projects')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .project-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .project-card:hover { transform: translateY(-10px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
    .progress { height: 8px; }
    .hero-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.85), rgba(118, 75, 162, 0.85)),
                    url('https://picsum.photos/1920/400?random=5');
        padding: 80px 0;
        color: white;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 60% 40%, rgba(255,255,255,0.15) 0%, transparent 60%);
        animation: float 8s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
</style>
@endpush

@section('content')
<div class="hero-section mb-5" data-aos="fade-down">
    <div class="container">
        <div class="text-center">
            <h1 class="display-3 fw-bold mb-3">Our Projects</h1>
            <p class="lead">Making a difference in communities around the world</p>
        </div>
    </div>
</div>

<div class="container">
<div class="row mb-4 g-2">
    <div class="col-12 col-md-8">
        <div class="input-group">
            <input type="text" id="searchProjects" class="form-control" placeholder="Search projects...">
            <button class="btn btn-danger"><i class="fas fa-search"></i></button>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <select id="filterCategory" class="form-select">
            <option value="">All Categories</option>
            <option value="education">Education</option>
            <option value="health">Health</option>
            <option value="water">Water & Sanitation</option>
            <option value="food">Food Security</option>
        </select>
    </div>
</div>

<div class="row g-4" id="projectsContainer">
    @forelse($projects as $project)
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="card project-card h-100 shadow-sm">
                @if($project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture)))
                    <img src="{{ asset('uploads/projects/' . $project->cover_picture) }}" class="card-img-top" alt="{{ $project->name }}" style="height: 250px; object-fit: cover;">
                @else
                    <div class="img-placeholder img-placeholder-project pattern-dots" style="height: 250px;">
                        <div class="icon-placeholder">
                            <i class="fas fa-hands-helping"></i>
                            <span>Project</span>
                        </div>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-danger">{{ $project->name }}</h5>
                    <p class="text-muted small"><i class="fas fa-map-marker-alt"></i> {{ $project->location ?? 'Global' }}</p>
                    <p class="card-text">{{ Str::limit($project->description, 120) }}</p>
                    
                    @if($project->amount)
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Goal: ₦{{ number_format($project->amount) }}</span>
                                <span class="text-success small fw-bold">75%</span>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                            </div>
                        </div>
                    @endif
                    
                    <a href="{{ route('project.show', $project->id) }}" class="btn btn-outline-danger mt-2">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <p class="mb-0">No projects available at the moment. Check back soon!</p>
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-5">
    {{ $projects->links() }}
</div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    $('#searchProjects').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#projectsContainer .col-md-4').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
</script>
@endpush
