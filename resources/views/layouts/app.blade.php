<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Christian Aid - Creating a world where everyone can live a full life, free from poverty">
    <meta name="keywords" content="charity, donation, aid, poverty, humanitarian">
    <meta name="author" content="Christian Aid">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Christian Aid - Donation Platform')">
    <meta property="og:description" content="Creating a world where everyone can live a full life, free from poverty">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Christian Aid - Donation Platform')">
    <meta property="twitter:description" content="Creating a world where everyone can live a full life, free from poverty">

    <title>@yield('title', 'Christian Aid - Donation Platform')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Image Placeholders -->
    <link href="{{ asset('css/image-placeholders.css') }}" rel="stylesheet">

    <!-- Mobile Responsive -->
    <link href="{{ asset('css/mobile-responsive.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary-color: #dc3545;
            --primary-dark: #c82333;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #1a1a2e;
            --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-2: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-3: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --gradient-4: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --gradient-primary: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.12);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 60px rgba(0,0,0,0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            scroll-behavior: smooth;
            overflow-x: hidden;
            background: #f8f9fa;
        }

        /* Top Bar */
        .top-bar {
            background: var(--gradient-primary);
            color: white;
            padding: 10px 0;
            font-size: 0.875rem;
            border-bottom: 2px solid rgba(255,255,255,0.1);
        }

        .top-bar a {
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 0 10px;
        }

        .top-bar a:hover {
            opacity: 0.8;
            transform: translateY(-1px);
        }

        .top-bar .social-icon {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            margin: 0 5px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .top-bar .social-icon:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-3px) scale(1.1);
        }

        /* Navbar Styles */
        .navbar {
            padding: 1rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(30px);
        }

        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .nav-link {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--dark-color) !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(220, 53, 69, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            background: rgba(220, 53, 69, 0.05);
            transform: translateY(-2px);
        }

        .nav-link i {
            margin-right: 6px;
            transition: transform 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.2) rotate(5deg);
        }

        .btn-donate {
            background: var(--gradient-primary) !important;
            border: none !important;
            color: white !important;
            font-weight: 700;
            padding: 0.6rem 1.5rem !important;
            border-radius: 50px !important;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-donate::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-donate:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-donate:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        .btn-donate i {
            animation: heartbeat 1.5s infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            10%, 30% { transform: scale(1.1); }
            20%, 40% { transform: scale(1); }
        }

        .navbar-toggler {
            border: 2px solid var(--primary-color);
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-toggler:hover {
            background: var(--primary-color);
            transform: rotate(90deg);
        }

        .navbar-toggler:hover .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }

        /* Footer Styles */
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 0;
            margin-top: 100px;
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient-primary);
        }

        .footer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(220, 53, 69, 0.05), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .footer-main {
            padding: 80px 0 40px;
            position: relative;
            z-index: 1;
        }

        .footer h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
            color: white;
        }

        .footer h5::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .footer-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            display: inline-block;
        }

        .footer-description {
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 0;
        }

        .footer a:hover {
            color: white;
            transform: translateX(8px);
            padding-left: 5px;
        }

        .footer a i {
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        .footer a:hover i {
            transform: translateX(3px);
        }

        .footer .social-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer .social-links a {
            width: 45px;
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            border: 2px solid rgba(255,255,255,0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .footer .social-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            transform: translateY(100%);
            transition: transform 0.4s ease;
        }

        .footer .social-links a i {
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
        }

        .footer .social-links a:hover {
            transform: translateY(-5px) scale(1.1);
            border-color: transparent;
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
        }

        .footer .social-links a:hover::before {
            transform: translateY(0);
        }

        .footer-newsletter {
            background: rgba(255,255,255,0.05);
            padding: 25px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }

        .footer-newsletter .form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .footer-newsletter .form-control:focus {
            background: rgba(255,255,255,0.12);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
            color: white;
        }

        .footer-newsletter .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .footer-newsletter .btn {
            background: var(--gradient-primary);
            border: none;
            padding: 12px 25px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .footer-newsletter .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
        }

        .footer-bottom {
            background: rgba(0,0,0,0.2);
            padding: 25px 0;
            border-top: 1px solid rgba(255,255,255,0.05);
            position: relative;
            z-index: 1;
        }

        .footer-bottom p {
            margin: 0;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
        }

        .footer-bottom .heart {
            color: var(--primary-color);
            animation: heartbeat 1.5s infinite;
            display: inline-block;
        }

        .footer-links-bottom {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .footer-links-bottom a {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            padding: 0;
        }

        .footer-links-bottom a:hover {
            color: white;
            transform: translateX(0) translateY(-2px);
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Loading Spinner */
        .loading-spinner {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .loading-spinner.active {
            opacity: 1;
            visibility: visible;
        }

        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
            border: 3px solid rgba(255,255,255,0.2);
        }

        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
            animation: bounceIn 0.6s ease;
        }

        @keyframes bounceIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .scroll-to-top:hover {
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 12px 35px rgba(220, 53, 69, 0.5);
        }

        .scroll-to-top i {
            animation: arrowBounce 1.5s infinite;
        }

        @keyframes arrowBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 12px; }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 10px;
            border: 2px solid #f1f1f1;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
            border-color: #e0e0e0;
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .navbar-brand { font-size: 1.5rem; }
            .nav-link { padding: 0.75rem 1rem !important; }
            .top-bar { text-align: center; }
            .footer h5 { margin-top: 30px; }
        }

        @media (max-width: 576px) {
            .navbar-brand { font-size: 1.25rem; }
            .btn-donate { padding: 0.5rem 1rem !important; font-size: 0.9rem; }
            .scroll-to-top { width: 45px; height: 45px; bottom: 20px; right: 20px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner-border text-danger" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <a href="mailto:info@christianaid.org"><i class="fas fa-envelope"></i> info@christianaid.org</a>
                    <a href="tel:+1234567890"><i class="fas fa-phone"></i> +1 (234) 567-890</a>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="me-3"><i class="fas fa-clock"></i> Mon-Fri: 9AM-5PM</span>
                    <a href="https://www.facebook.com/" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-hands-helping"></i>
                <span>Christian Aid</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            <i class="fas fa-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projects.list') }}">
                            <i class="fas fa-project-diagram"></i> Projects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact.show') }}">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    @auth('donor')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('donor.profile') }}">
                                <i class="fas fa-user-circle"></i> Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('donor.logout') }}">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('donor.login') }}">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                    @endauth
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-donate" href="{{ route('donate') }}">
                            <i class="fas fa-heart"></i> Donate Now
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-main">
            <div class="container">
                <div class="row g-4">
                    <!-- About Section -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="footer-brand">
                            <i class="fas fa-hands-helping"></i> Christian Aid
                        </div>
                        <p class="footer-description">
                            Creating a world where everyone can live a full life, free from poverty and injustice. Together, we can make a lasting difference.
                        </p>
                        <div class="social-links">
                            <a href="#" target="_blank" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" target="_blank" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" target="_blank" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" target="_blank" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" target="_blank" title="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <h5>Quick Links</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="{{ route('home') }}">
                                    <i class="fas fa-chevron-right"></i> Home
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('about') }}">
                                    <i class="fas fa-chevron-right"></i> About Us
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('projects.list') }}">
                                    <i class="fas fa-chevron-right"></i> Projects
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('contact.show') }}">
                                    <i class="fas fa-chevron-right"></i> Contact
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('donate') }}">
                                    <i class="fas fa-chevron-right"></i> Donate
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Resources -->
                    <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <h5>Resources</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="#">
                                    <i class="fas fa-chevron-right"></i> Our Impact
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#">
                                    <i class="fas fa-chevron-right"></i> Annual Report
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#">
                                    <i class="fas fa-chevron-right"></i> FAQ
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#">
                                    <i class="fas fa-chevron-right"></i> Privacy Policy
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#">
                                    <i class="fas fa-chevron-right"></i> Terms of Service
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <h5>Stay Connected</h5>
                        <p class="footer-description">Subscribe to our newsletter for updates on our latest projects and impact stories.</p>
                        <div class="footer-newsletter">
                            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                                </div>
                                <div class="mb-3">
                                    <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                                </div>
                                <div class="mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-paper-plane me-2"></i> Subscribe Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p>&copy; {{ date('Y') }} OLuwagbenga Osikomaya.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p>Made with <span class="heart"><i class="fas fa-heart"></i></span> for a better world</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Navbar scroll effect with smooth transition
        let lastScroll = 0;
        const navbar = document.getElementById('mainNavbar');

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            lastScroll = currentScroll;
        });

        // Scroll to top button with smooth animation
        const scrollToTopBtn = document.getElementById('scrollToTop');

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Auto-hide alerts with fade effect
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);

        // Newsletter form submission with loading state
        $('.newsletter-form').on('submit', function(e) {
            const spinner = $('#loadingSpinner');
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();

            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i> Subscribing...');
            submitBtn.prop('disabled', true);
            spinner.addClass('active');

            // Simulate loading (remove this in production)
            setTimeout(function() {
                spinner.removeClass('active');
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }, 1000);
        });

        // Mobile menu close on link click
        $('.navbar-nav .nav-link').on('click', function() {
            if (window.innerWidth < 992) {
                $('.navbar-collapse').collapse('hide');
            }
        });

        // Add active class to current page nav link
        const currentPath = window.location.pathname;
        $('.navbar-nav .nav-link').each(function() {
            const linkPath = $(this).attr('href');
            if (linkPath && currentPath.includes(linkPath) && linkPath !== '/') {
                $(this).addClass('active');
            }
        });

        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 800);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
