@extends('layouts.app')

@section('title', $post->title)

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .post-hero { position: relative; height: 400px; background-size: cover; background-position: center; }
    .post-hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); }
    .post-hero-content { position: relative; z-index: 1; color: white; height: 100%; display: flex; align-items: center; }
    .post-content { font-size: 1.1rem; line-height: 1.8; }
    .author-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px; padding: 25px; }
    .share-sticky { position: sticky; top: 100px; }
</style>
@endpush

@section('content')
<div class="post-hero {{ $post->image && file_exists(public_path('uploads/posts/' . $post->image)) ? '' : 'img-placeholder-post pattern-dots' }}" style="{{ $post->image && file_exists(public_path('uploads/posts/' . $post->image)) ? 'background-image: url(' . asset('uploads/posts/' . $post->image) . ');' : '' }}">
    <div class="container post-hero-content">
        <div data-aos="fade-up">
            <div class="mb-3">
                <span class="badge bg-danger">News</span>
                <span class="text-white ms-2"><i class="far fa-clock"></i> {{ $post->created_at->format('M d, Y') }}</span>
                <span class="text-white ms-2"><i class="far fa-eye"></i> 1,234 views</span>
            </div>
            <h1 class="display-4 fw-bold mb-3">{{ $post->title }}</h1>
            <p class="lead">By {{ $post->author ?? 'Christian Aid Team' }}</p>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" data-aos="fade-right">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">{{ $post->title }}</li>
                </ol>
            </nav>

            <div class="card shadow-sm mb-4" data-aos="fade-up">
                <div class="card-body p-5">
                    <div class="post-content">
                        {!! nl2br(e($post->description)) !!}
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <h4 class="mb-3">Share This Story</h4>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-primary">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" class="btn btn-info text-white">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <button onclick="copyToClipboard()" class="btn btn-secondary">
                            <i class="fas fa-link"></i> Copy Link
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="share-sticky">
                <div class="author-card mb-4" data-aos="fade-left">
                    <div class="text-center mb-3">
                        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x text-primary"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-2">{{ $post->author ?? 'Christian Aid Team' }}</h5>
                    <p class="text-center small mb-0">Content Writer</p>
                </div>

                <div class="card shadow-sm mb-4" data-aos="fade-left" data-aos-delay="100">
                    <div class="card-body">
                        <h5 class="mb-3">Latest Stories</h5>
                        @for($i = 0; $i < 3; $i++)
                            <div class="mb-3 pb-3 border-bottom">
                                <h6><a href="#" class="text-decoration-none text-dark">Latest Story {{ $i + 1 }}</a></h6>
                                <small class="text-muted">{{ now()->subDays($i)->format('M d, Y') }}</small>
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="card shadow-sm bg-danger text-white" data-aos="fade-left" data-aos-delay="200">
                    <div class="card-body text-center p-4">
                        <h5 class="mb-3">Support Our Work</h5>
                        <p>Your donation helps us continue sharing impactful stories</p>
                        <a href="{{ route('donate') }}" class="btn btn-light btn-lg w-100">Donate Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Related Stories</h2>
        <div class="row g-4">
            @for($i = 0; $i < 3; $i++)
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                    <div class="card h-100 shadow-sm">
                        <div class="img-placeholder img-placeholder-post pattern-dots" style="height: 200px;">
                            <div class="icon-placeholder">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Related Story {{ $i + 1 }}</h5>
                            <p class="card-text">Discover more inspiring stories...</p>
                            <a href="#" class="btn btn-outline-danger">Read More</a>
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
<script>
    AOS.init({ duration: 800, once: true });
    
    function copyToClipboard() {
        navigator.clipboard.writeText(window.location.href);
        
        // Toast notification
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" onclick="this.closest('.position-fixed').remove()"></button>
                </div>
                <div class="toast-body">Link copied to clipboard!</div>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
@endpush
