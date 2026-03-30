@extends('layouts.app')

@section('title', 'Home - Christian Aid')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .hero-section {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.85), rgba(108, 117, 125, 0.85)),
                    url('https://picsum.photos/1920/600?random=1');
        min-height: 600px;
        display: flex;
        align-items: center;
        color: white;
        position: relative;
        overflow: hidden;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                    radial-gradient(circle at 70% 80%, rgba(255,255,255,0.08) 0%, transparent 50%);
        animation: pulse 8s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
    .hero-content { position: relative; z-index: 1; }
    .stats-counter { font-size: 3rem; font-weight: bold; }
    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
    .impact-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px; }
    .pulse-btn { animation: pulse 2s infinite; }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h1 class="display-2 fw-bold mb-4">Creating a World Free from Poverty</h1>
                <p class="lead mb-4">Christian Aid exists to create a world where everyone can live a full life, free from poverty and injustice.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('donate') }}" class="btn btn-danger btn-lg pulse-btn">
                        <i class="fas fa-heart"></i> Donate Now
                    </a>
                    <a href="{{ route('projects.list') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-project-diagram"></i> View Projects
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Impact Statistics -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="0">
                <div class="impact-card p-4">
                    <i class="fas fa-users fa-3x mb-3"></i>
                    <div class="stats-counter" data-target="50000">0</div>
                    <p class="mb-0">Lives Impacted</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="impact-card p-4">
                    <i class="fas fa-project-diagram fa-3x mb-3"></i>
                    <div class="stats-counter" data-target="150">0</div>
                    <p class="mb-0">Active Projects</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="impact-card p-4">
                    <i class="fas fa-globe fa-3x mb-3"></i>
                    <div class="stats-counter" data-target="45">0</div>
                    <p class="mb-0">Countries Served</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="impact-card p-4">
                    <i class="fas fa-hand-holding-heart fa-3x mb-3"></i>
                    <div class="stats-counter" data-target="10000">0</div>
                    <p class="mb-0">Donors</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest Stories -->
<div class="container my-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold">Latest Stories</h2>
        <p class="lead text-muted">Read about the impact we're making around the world</p>
    </div>
    
    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card h-100 shadow-sm card-hover border-0">
                    @if($post->image && file_exists(public_path('uploads/posts/' . $post->image)))
                        <img src="{{ asset('uploads/posts/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="img-placeholder img-placeholder-post pattern-dots" style="height: 250px;">
                            <div class="icon-placeholder">
                                <i class="fas fa-newspaper"></i>
                                <span>News Story</span>
                            </div>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge bg-danger">News</span>
                            <span class="text-muted small ms-2"><i class="far fa-clock"></i> {{ $post->created_at->diffForHumans() }}</span>
                        </div>
                        <h5 class="card-title text-danger">{{ $post->title }}</h5>
                        <p class="text-muted small">By {{ $post->author ?? 'Christian Aid Team' }}</p>
                        <p class="card-text">{{ Str::limit($post->description, 100) }}</p>
                        <a href="{{ route('post.show', $post->id) }}" class="btn btn-outline-danger mt-auto">
                            Read More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center" data-aos="fade-up">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <p class="mb-0">We are yet to publish any post, please check back later.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links() }}
    </div>
</div>

<!-- Call to Action -->
<div class="bg-danger text-white py-5 my-5" data-aos="fade-up">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-8 text-center text-md-start">
                <h2 class="display-5 fw-bold mb-3">Make a Difference Today</h2>
                <p class="lead mb-0">We'll use your donations to help families around the world to overcome poverty and injustice, wherever the need is greatest.</p>
            </div>
            <div class="col-md-4 text-center">
                <a href="{{ route('donate') }}" class="btn btn-light btn-lg px-5 py-3 pulse-btn">
                    <i class="fas fa-heart"></i> DONATE NOW
                </a>
            </div>
        </div>
    </div>
</div>

<!-- How We Help -->
<div class="container my-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold">How We Help</h2>
        <p class="lead text-muted">Our approach to ending poverty</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-graduation-cap fa-4x text-primary"></i>
                </div>
                <h4>Education</h4>
                <p class="text-muted">Providing quality education and learning opportunities for children and adults.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-heartbeat fa-4x text-danger"></i>
                </div>
                <h4>Healthcare</h4>
                <p class="text-muted">Ensuring access to essential healthcare services and medical support.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-tint fa-4x text-info"></i>
                </div>
                <h4>Clean Water</h4>
                <p class="text-muted">Building sustainable water and sanitation systems for communities.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    // Animated counters
    const counters = document.querySelectorAll('.stats-counter');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = +counter.getAttribute('data-target');
        const increment = target / speed;
        let count = 0;
        
        const updateCount = () => {
            count += increment;
            if (count < target) {
                counter.innerText = Math.ceil(count).toLocaleString();
                setTimeout(updateCount, 10);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };
        updateCount();
    };
    
    // Intersection Observer for counters
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
</script>
@endpush
