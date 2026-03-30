@extends('layouts.app')

@section('title', $project->name)

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
<style>
    .project-hero { position: relative; height: 500px; background-size: cover; background-position: center; }
    .project-hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); }
    .project-hero-content { position: relative; z-index: 1; color: white; height: 100%; display: flex; align-items: center; }
    .stats-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px; padding: 30px; }
    .share-btn { width: 40px; height: 40px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 5px; }
</style>
@endpush

@section('content')
<div class="project-hero {{ $project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture)) ? '' : 'img-placeholder-hero pattern-dots' }}" style="{{ $project->cover_picture && file_exists(public_path('uploads/projects/' . $project->cover_picture)) ? 'background-image: url(' . asset('uploads/projects/' . $project->cover_picture) . ');' : '' }}">
    <div class="container project-hero-content">
        <div data-aos="fade-up">
            <h1 class="display-3 fw-bold mb-3">{{ $project->name }}</h1>
            <p class="lead"><i class="fas fa-map-marker-alt"></i> {{ $project->location ?? 'Global' }}</p>
            @if($project->manager)
                <p><i class="fas fa-user-tie"></i> Project Manager: {{ $project->manager }}</p>
            @endif
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" data-aos="fade-right">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('projects.list') }}">Projects</a></li>
                    <li class="breadcrumb-item active">{{ $project->name }}</li>
                </ol>
            </nav>

            <div class="card shadow-sm mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <h2 class="mb-4">About This Project</h2>
                    <div class="project-description">
                        {!! nl2br(e($project->description)) !!}
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <h3 class="mb-4">Share This Project</h3>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Help us spread the word:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn bg-primary text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($project->name) }}" target="_blank" class="share-btn bg-info text-white">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($project->name . ' - ' . url()->current()) }}" target="_blank" class="share-btn bg-success text-white">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn bg-primary text-white">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <button onclick="copyToClipboard()" class="share-btn bg-secondary text-white">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="stats-card mb-4" data-aos="fade-left">
                @if($project->amount)
                    <h3 class="mb-4">Funding Progress</h3>
                    <div class="mb-4">
                        <h2 class="display-4 fw-bold">₦{{ number_format($project->amount * 0.75) }}</h2>
                        <p class="mb-0">raised of ₦{{ number_format($project->amount) }} goal</p>
                    </div>
                    <div class="progress mb-3" style="height: 12px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-4"><strong>75%</strong> funded</p>
                @endif
                
                <div class="d-grid gap-2">
                    <a href="{{ route('donate') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-heart"></i> Donate Now
                    </a>
                    @auth('donor')
                        <a href="{{ route('donor.donate') }}" class="btn btn-outline-light">
                            <i class="fas fa-user"></i> Donate as Member
                        </a>
                    @endauth
                </div>
            </div>

            <div class="card shadow-sm" data-aos="fade-left" data-aos-delay="100">
                <div class="card-body">
                    <h5 class="mb-3">Project Impact</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> 500+ Lives Impacted</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> 50+ Donors</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> 10+ Communities</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Related Projects</h2>
        <div class="row g-4">
            @for($i = 0; $i < 3; $i++)
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                    <div class="card h-100 shadow-sm">
                        <div class="img-placeholder img-placeholder-project pattern-dots" style="height: 200px;">
                            <div class="icon-placeholder">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Related Project {{ $i + 1 }}</h5>
                            <p class="card-text">Discover more ways to make an impact...</p>
                            <a href="#" class="btn btn-outline-danger">Learn More</a>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    function copyToClipboard() {
        navigator.clipboard.writeText(window.location.href);
        alert('Link copied to clipboard!');
    }
</script>
@endpush
