@extends('layouts.app')

@section('title', 'About Us - Christian Aid')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .about-hero {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.85), rgba(118, 75, 162, 0.85)),
                    url('https://picsum.photos/1920/400?random=2');
        min-height: 400px;
        display: flex;
        align-items: center;
        color: white;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.15) 0%, transparent 50%);
        animation: glow 6s ease-in-out infinite;
    }
    @keyframes glow {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    .mission-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 40px;
        height: 100%;
    }
    .value-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 15px;
    }
    .value-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    .team-member {
        text-align: center;
        transition: all 0.3s ease;
    }
    .team-member:hover {
        transform: translateY(-10px);
    }
    .team-member img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="about-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-right">
                <h1 class="display-3 fw-bold mb-4">About Christian Aid</h1>
                <p class="lead">We are a global movement of people, churches and local organizations who passionately believe in a world where everyone can live a full life, free from poverty.</p>
            </div>
        </div>
    </div>
</div>

<!-- Mission & Vision -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-6" data-aos="fade-up">
            <div class="mission-card">
                <i class="fas fa-bullseye fa-3x mb-3"></i>
                <h2 class="mb-4">Our Mission</h2>
                <p class="lead">To create a world where everyone can live a full life, free from poverty. We work globally for profound change that eradicates the causes of poverty, striving to achieve equality, dignity and freedom for all.</p>
            </div>
        </div>
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="mission-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="fas fa-eye fa-3x mb-3"></i>
                <h2 class="mb-4">Our Vision</h2>
                <p class="lead">A world where everyone can live a full life, free from poverty and injustice. We envision communities where people have control over their own lives, where they can thrive and prosper.</p>
            </div>
        </div>
    </div>
</div>

<!-- Our Story -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                <p class="lead mb-4">Founded with a vision to end poverty and injustice, Christian Aid has been at the forefront of humanitarian work for decades.</p>
                <p>We work in partnership with local organizations in some of the world's poorest communities. Together, we help people to improve their own lives and tackle the causes of poverty and injustice.</p>
                <p>Our approach is based on the belief that everyone has the right to a life of dignity and opportunity, regardless of their faith or nationality.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="img-placeholder img-placeholder-about pattern-dots" style="height: 400px; border-radius: 15px;">
                    <div class="icon-placeholder">
                        <i class="fas fa-hands-helping"></i>
                        <span>Our Story</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Our Values -->
<div class="container my-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold">Our Core Values</h2>
        <p class="lead text-muted">The principles that guide everything we do</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <div class="card value-card shadow-sm h-100 p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-heart fa-4x text-danger"></i>
                </div>
                <h4 class="text-center mb-3">Compassion</h4>
                <p class="text-center text-muted">We are moved by the suffering of others and act with empathy and care to alleviate poverty and injustice.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card value-card shadow-sm h-100 p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-balance-scale fa-4x text-primary"></i>
                </div>
                <h4 class="text-center mb-3">Equality</h4>
                <p class="text-center text-muted">We believe in the equal worth of every human being and work to ensure everyone has equal opportunities.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card value-card shadow-sm h-100 p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-hands-helping fa-4x text-success"></i>
                </div>
                <h4 class="text-center mb-3">Partnership</h4>
                <p class="text-center text-muted">We work alongside local communities and organizations, respecting their knowledge and expertise.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card value-card shadow-sm h-100 p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-shield-alt fa-4x text-info"></i>
                </div>
                <h4 class="text-center mb-3">Integrity</h4>
                <p class="text-center text-muted">We are honest, transparent and accountable in all our actions and relationships.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
            <div class="card value-card shadow-sm h-100 p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-lightbulb fa-4x text-warning"></i>
                </div>
                <h4 class="text-center mb-3">Innovation</h4>
                <p class="text-center text-muted">We embrace new ideas and approaches to create lasting change and maximize our impact.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
            <div class="card value-card shadow-sm h-100 p-4">
                <div class="text-center mb-3">
                    <i class="fas fa-fist-raised fa-4x text-danger"></i>
                </div>
                <h4 class="text-center mb-3">Courage</h4>
                <p class="text-center text-muted">We speak truth to power and stand with the marginalized, even when it's difficult.</p>
            </div>
        </div>
    </div>
</div>

<!-- Leadership Team -->
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold">Our Leadership Team</h2>
            <p class="lead text-muted">Meet the people leading our mission</p>
        </div>
        
        <div class="row g-4">
            @for($i = 0; $i < 4; $i++)
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                    <div class="team-member">
                        <img src="https://ui-avatars.com/api/?name=Leader+{{ $i + 1 }}&size=150&background=667eea&color=fff" alt="Team Member">
                        <h5 class="mt-3 mb-1">Leader Name {{ $i + 1 }}</h5>
                        <p class="text-muted mb-2">Executive Director</p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-info me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-danger"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>

<!-- Impact Statistics -->
<div class="container my-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold">Our Global Impact</h2>
        <p class="lead text-muted">Numbers that tell our story</p>
    </div>
    
    <div class="row g-4 text-center">
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="0">
            <div class="p-4">
                <i class="fas fa-globe fa-3x text-primary mb-3"></i>
                <h2 class="display-4 fw-bold text-primary">45+</h2>
                <p class="text-muted">Countries</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="p-4">
                <i class="fas fa-users fa-3x text-success mb-3"></i>
                <h2 class="display-4 fw-bold text-success">2M+</h2>
                <p class="text-muted">Lives Impacted</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="p-4">
                <i class="fas fa-project-diagram fa-3x text-danger mb-3"></i>
                <h2 class="display-4 fw-bold text-danger">500+</h2>
                <p class="text-muted">Active Projects</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="p-4">
                <i class="fas fa-handshake fa-3x text-warning mb-3"></i>
                <h2 class="display-4 fw-bold text-warning">200+</h2>
                <p class="text-muted">Partner Organizations</p>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="bg-danger text-white py-5" data-aos="fade-up">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Join Us in Making a Difference</h2>
        <p class="lead mb-4">Together, we can create a world free from poverty and injustice</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('donate') }}" class="btn btn-light btn-lg">
                <i class="fas fa-heart"></i> Donate Now
            </a>
            <a href="{{ route('contact.show') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-envelope"></i> Get Involved
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
</script>
@endpush
