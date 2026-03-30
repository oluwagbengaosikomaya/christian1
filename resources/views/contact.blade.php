@extends('layouts.app')

@section('title', 'Contact Us - Christian Aid')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .contact-hero {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.85), rgba(108, 117, 125, 0.85)),
                    url('https://picsum.photos/1920/300?random=3');
        min-height: 300px;
        display: flex;
        align-items: center;
        color: white;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        overflow: hidden;
    }
    .contact-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.12) 0%, transparent 50%);
        animation: shimmer 5s ease-in-out infinite;
    }
    @keyframes shimmer {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
    }
    .contact-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 50px rgba(0,0,0,0.15);
    }
    .info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 30px;
        height: 100%;
    }
    .info-card i {
        font-size: 2.5rem;
        margin-bottom: 15px;
    }
    #map {
        height: 400px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .form-control:focus, .form-select:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="contact-hero">
    <div class="container">
        <div data-aos="fade-right">
            <h1 class="display-3 fw-bold mb-3">Get In Touch</h1>
            <p class="lead">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </div>
</div>

<!-- Contact Information Cards -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <div class="info-card text-center">
                <i class="fas fa-map-marker-alt"></i>
                <h4 class="mb-3">Visit Us</h4>
                <p class="mb-0">123 Charity Street<br>Lagos, Nigeria<br>100001</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="info-card text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="fas fa-phone-alt"></i>
                <h4 class="mb-3">Call Us</h4>
                <p class="mb-0">
                    <a href="tel:+2341234567890" class="text-white text-decoration-none">+234 123 456 7890</a><br>
                    <a href="tel:+2349876543210" class="text-white text-decoration-none">+234 987 654 3210</a>
                </p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="info-card text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <i class="fas fa-envelope"></i>
                <h4 class="mb-3">Email Us</h4>
                <p class="mb-0">
                    <a href="mailto:info@christianaid.org" class="text-white text-decoration-none">info@christianaid.org</a><br>
                    <a href="mailto:support@christianaid.org" class="text-white text-decoration-none">support@christianaid.org</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Contact Form & Map -->
<div class="container my-5">
    <div class="row g-5">
        <!-- Contact Form -->
        <div class="col-lg-6" data-aos="fade-right">
            <div class="contact-card p-5">
                <h2 class="mb-4">Send Us a Message</h2>
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                    @csrf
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
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone_number" class="form-control form-control-lg">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <select name="subject" class="form-select form-select-lg" required>
                                <option value="">Select a subject</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Donation Question">Donation Question</option>
                                <option value="Partnership">Partnership Opportunity</option>
                                <option value="Volunteer">Volunteer Inquiry</option>
                                <option value="Media">Media Request</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control form-control-lg" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-danger btn-lg w-100">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Map & Additional Info -->
        <div class="col-lg-6" data-aos="fade-left">
            <div class="mb-4">
                <h2 class="mb-4">Find Us Here</h2>
                <div id="map"></div>
            </div>

            <div class="card border-0 shadow-sm p-4">
                <h4 class="mb-3">Office Hours</h4>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-clock text-danger me-2"></i>
                        <strong>Monday - Friday:</strong> 9:00 AM - 5:00 PM
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock text-danger me-2"></i>
                        <strong>Saturday:</strong> 10:00 AM - 2:00 PM
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock text-danger me-2"></i>
                        <strong>Sunday:</strong> Closed
                    </li>
                </ul>
            </div>

            <div class="card border-0 shadow-sm p-4 mt-4">
                <h4 class="mb-3">Follow Us</h4>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary btn-lg">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-info btn-lg text-white">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-danger btn-lg">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-primary btn-lg">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="btn btn-danger btn-lg">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold">Frequently Asked Questions</h2>
            <p class="lead text-muted">Quick answers to common questions</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion" data-aos="fade-up">
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How can I make a donation?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can make a donation through our secure online donation page. We accept various payment methods including credit cards, debit cards, and bank transfers.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is my donation tax-deductible?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, Christian Aid is a registered 501(c)(3) organization. All donations are tax-deductible to the extent allowed by law. You will receive a receipt for your records.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How can I volunteer?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We welcome volunteers! Please fill out the contact form above with "Volunteer" as the subject, and our team will get back to you with available opportunities.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Where does my donation go?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Your donation goes directly to supporting our programs and projects around the world. We maintain transparency in our financial reporting and ensure maximum impact for every dollar donated.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    // Initialize map
    const map = L.map('map').setView([6.5244, 3.3792], 13); // Lagos coordinates

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([6.5244, 3.3792]).addTo(map)
        .bindPopup('<b>Christian Aid</b><br>123 Charity Street, Lagos')
        .openPopup();

    // Form submission with loading state
    $('#contactForm').on('submit', function() {
        const btn = $(this).find('button[type="submit"]');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...').prop('disabled', true);
    });
</script>
@endpush
