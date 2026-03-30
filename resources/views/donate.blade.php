@extends('layouts.app')

@section('title', 'Donate Now')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .donate-hero {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.85), rgba(108, 117, 125, 0.85)),
                    url('https://picsum.photos/1920/400?random=4');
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
    .donate-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 50% 50%, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: heartbeat 3s ease-in-out infinite;
    }
    @keyframes heartbeat {
        0%, 100% { transform: scale(1); }
        25% { transform: scale(1.05); }
        50% { transform: scale(1); }
        75% { transform: scale(1.05); }
    }
    .amount-btn {
        border: 2px solid #dee2e6;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .amount-btn:hover, .amount-btn.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: scale(1.05);
    }
    .donation-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .impact-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="donate-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h1 class="display-3 fw-bold mb-4">Make a Difference Today</h1>
                <p class="lead">Your generosity can transform lives and bring hope to communities in need. Every donation counts.</p>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <!-- Donation Information -->
        <div class="col-lg-6" data-aos="fade-right">
            <h2 class="mb-4">Why Your Donation Matters</h2>
            
            <div class="impact-badge">
                <h5 class="mb-2"><i class="fas fa-hand-holding-heart"></i> Your Impact</h5>
                <p class="mb-0">100% of your donation goes directly to our programs</p>
            </div>

            <div class="accordion" id="donationAccordion">
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#fund1">
                            <i class="fas fa-graduation-cap text-primary me-2"></i> Scholarship Fund
                        </button>
                    </h2>
                    <div id="fund1" class="accordion-collapse collapse show" data-bs-parent="#donationAccordion">
                        <div class="accordion-body">
                            This fund helps small NGOs from the least developed countries attend Christian Aid conferences and access educational resources.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fund2">
                            <i class="fas fa-award text-warning me-2"></i> Awards Fund
                        </button>
                    </h2>
                    <div id="fund2" class="accordion-collapse collapse" data-bs-parent="#donationAccordion">
                        <div class="accordion-body">
                            Support the Christian Aid Awards Program, which annually honors excellence and innovation among NGOs in several categories.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fund3">
                            <i class="fas fa-balance-scale text-info me-2"></i> Code of Ethics Initiative
                        </button>
                    </h2>
                    <div id="fund3" class="accordion-collapse collapse" data-bs-parent="#donationAccordion">
                        <div class="accordion-body">
                            Support the ongoing development of the Code of Ethics Initiative, promoting transparency and accountability.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fund4">
                            <i class="fas fa-globe text-success me-2"></i> Founders International Fund
                        </button>
                    </h2>
                    <div id="fund4" class="accordion-collapse collapse" data-bs-parent="#donationAccordion">
                        <div class="accordion-body">
                            This endowment provides grants supporting activities of small but effective NGOs internationally.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fund5">
                            <i class="fas fa-tools text-danger me-2"></i> Capacity Building Program
                        </button>
                    </h2>
                    <div id="fund5" class="accordion-collapse collapse" data-bs-parent="#donationAccordion">
                        <div class="accordion-body">
                            Support the development of capacity building trainings and new resources for organizations worldwide.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fund6">
                            <i class="fas fa-hands-helping text-primary me-2"></i> General Support
                        </button>
                    </h2>
                    <div id="fund6" class="accordion-collapse collapse" data-bs-parent="#donationAccordion">
                        <div class="accordion-body">
                            Help Christian Aid expand its programs and build its worldwide membership to reach more communities.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-4">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Tax Deductible:</strong> Christian Aid is a registered 501(c)(3) tax-exempt organization. All donations are tax-deductible.
            </div>
        </div>

        <!-- Donation Form -->
        <div class="col-lg-6" data-aos="fade-left">
            <div class="donation-card p-5">
                <h3 class="mb-4"><i class="fas fa-heart text-danger"></i> Donation Form</h3>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('donate.guest') }}" method="POST" id="donationForm">
                    @csrf
                    
                    <!-- Quick Amount Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Amount</label>
                        <div class="row g-2">
                            <div class="col-6 col-md-4">
                                <div class="amount-btn p-3 text-center rounded" data-amount="1000">
                                    <h5 class="mb-0">₦1,000</h5>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="amount-btn p-3 text-center rounded" data-amount="5000">
                                    <h5 class="mb-0">₦5,000</h5>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="amount-btn p-3 text-center rounded" data-amount="10000">
                                    <h5 class="mb-0">₦10,000</h5>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="amount-btn p-3 text-center rounded" data-amount="25000">
                                    <h5 class="mb-0">₦25,000</h5>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="amount-btn p-3 text-center rounded" data-amount="50000">
                                    <h5 class="mb-0">₦50,000</h5>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="amount-btn p-3 text-center rounded" data-amount="100000">
                                    <h5 class="mb-0">₦100,000</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Custom Amount (₦) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="customAmount" class="form-control form-control-lg" min="100" value="1000" required>
                        <small class="text-muted">Minimum donation: ₦100</small>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Your Information</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control form-control-lg" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control form-control-lg" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-lg" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" class="form-control form-control-lg" required>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Subscribe to our newsletter for updates
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-danger btn-lg w-100 py-3">
                                <i class="fas fa-heart"></i> DONATE NOW
                            </button>
                        </div>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-2">
                        <i class="fas fa-lock"></i> Secure payment powered by Paystack
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <i class="fab fa-cc-visa fa-2x text-muted"></i>
                        <i class="fab fa-cc-mastercard fa-2x text-muted"></i>
                        <i class="fas fa-credit-card fa-2x text-muted"></i>
                    </div>
                </div>
            </div>

            @auth('donor')
                <div class="alert alert-success mt-4">
                    <i class="fas fa-user-check me-2"></i>
                    <strong>Logged in as donor?</strong> 
                    <a href="{{ route('donor.donate') }}" class="alert-link">Click here to donate from your account</a>
                </div>
            @endauth
        </div>
    </div>
</div>

<!-- Impact Section -->
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold">Your Donation Impact</h2>
            <p class="lead text-muted">See how your contribution makes a difference</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <i class="fas fa-book-reader fa-4x text-primary mb-3"></i>
                    <h4>₦5,000</h4>
                    <p class="text-muted">Provides school supplies for 10 children</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <i class="fas fa-tint fa-4x text-info mb-3"></i>
                    <h4>₦25,000</h4>
                    <p class="text-muted">Provides clean water access for a family</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <i class="fas fa-heartbeat fa-4x text-danger mb-3"></i>
                    <h4>₦50,000</h4>
                    <p class="text-muted">Provides medical care for 20 people</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    // Amount button selection
    $('.amount-btn').on('click', function() {
        $('.amount-btn').removeClass('active');
        $(this).addClass('active');
        const amount = $(this).data('amount');
        $('#customAmount').val(amount);
    });

    // Form submission with loading state
    $('#donationForm').on('submit', function() {
        const btn = $(this).find('button[type="submit"]');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...').prop('disabled', true);
    });
</script>
@endpush
