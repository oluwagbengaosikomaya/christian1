@extends('layouts.app')

@section('title', 'Payment Successful')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .success-animation {
        width: 150px;
        height: 150px;
        margin: 0 auto 30px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        animation: scaleIn 0.5s ease-out;
    }
    
    @keyframes scaleIn {
        0% { transform: scale(0); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .checkmark {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: block;
        stroke-width: 3;
        stroke: #fff;
        stroke-miterlimit: 10;
        box-shadow: inset 0px 0px 0px #7ac142;
        animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
    }
    
    .checkmark__circle {
        stroke-dasharray: 166;
        stroke-dashoffset: 166;
        stroke-width: 3;
        stroke-miterlimit: 10;
        stroke: #fff;
        fill: none;
        animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }
    
    .checkmark__check {
        transform-origin: 50% 50%;
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }
    
    @keyframes stroke {
        100% { stroke-dashoffset: 0; }
    }
    
    .confetti {
        position: fixed;
        width: 10px;
        height: 10px;
        background: #f0f;
        position: absolute;
        animation: confetti-fall 3s linear infinite;
    }
    
    @keyframes confetti-fall {
        to { transform: translateY(100vh) rotate(360deg); opacity: 0; }
    }
</style>
@endpush

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0" data-aos="zoom-in">
                <div class="card-body text-center p-5">
                    <div class="success-animation">
                        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                            <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                        </svg>
                    </div>
                    
                    <h1 class="display-4 fw-bold text-success mb-3" data-aos="fade-up" data-aos-delay="200">
                        Payment Successful!
                    </h1>
                    
                    <p class="lead text-muted mb-4" data-aos="fade-up" data-aos-delay="300">
                        Thank you for your generous donation to Christian Aid
                    </p>
                    
                    <div class="alert alert-success d-inline-block" data-aos="fade-up" data-aos-delay="400">
                        <i class="fas fa-check-circle me-2"></i>
                        Your transaction has been completed successfully
                    </div>
                    
                    <div class="row my-5" data-aos="fade-up" data-aos-delay="500">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                                <h5>Lives Impacted</h5>
                                <p class="text-muted mb-0">Your donation will help change lives</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                                <h5>Receipt Sent</h5>
                                <p class="text-muted mb-0">Check your email for details</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-shield-alt fa-2x text-success mb-2"></i>
                                <h5>Secure Payment</h5>
                                <p class="text-muted mb-0">Your transaction is protected</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3 justify-content-center flex-wrap" data-aos="fade-up" data-aos-delay="600">
                        @auth('donor')
                            <a href="{{ route('donor.profile') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-user"></i> View Profile
                            </a>
                        @endauth
                        <a href="{{ route('projects.list') }}" class="btn btn-outline-danger btn-lg">
                            <i class="fas fa-project-diagram"></i> View Projects
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                    </div>
                    
                    <div class="mt-5 pt-4 border-top" data-aos="fade-up" data-aos-delay="700">
                        <h5 class="mb-3">Share Your Good Deed</h5>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('home')) }}" target="_blank" class="btn btn-primary">
                                <i class="fab fa-facebook-f"></i> Share
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode('I just donated to Christian Aid! Join me in making a difference.') }}&url={{ urlencode(route('home')) }}" target="_blank" class="btn btn-info text-white">
                                <i class="fab fa-twitter"></i> Tweet
                            </a>
                            <a href="https://wa.me/?text={{ urlencode('I just donated to Christian Aid! Join me in making a difference. ' . route('home')) }}" target="_blank" class="btn btn-success">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="800">
                <p class="text-muted">
                    <i class="fas fa-question-circle"></i> Need help? 
                    <a href="{{ route('contact.show') }}" class="text-decoration-none">Contact our support team</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    // Confetti animation
    setTimeout(() => {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }, 500);
    
    // Additional confetti bursts
    setTimeout(() => {
        confetti({
            particleCount: 50,
            angle: 60,
            spread: 55,
            origin: { x: 0 }
        });
        confetti({
            particleCount: 50,
            angle: 120,
            spread: 55,
            origin: { x: 1 }
        });
    }, 1000);
</script>
@endpush
