@extends('layouts.app')

@section('content')
<!-- About Us Section -->
<section class="py-5 bg-light overflow-hidden">
    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 text-warning">About University Enclave</h2>
            <p class="lead text-muted">Modern housing solutions designed for your comfort and lifestyle.</p>
            <div class="mx-auto" style="width: 80px; height: 3px; background-color: #f0c040;"></div>
        </div>

        <div class="row align-items-center gy-4">

            <!-- Left Side Image -->
            <div class="col-lg-6">
                <div class="position-relative about-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80"
                         class="img-fluid rounded-4 shadow-lg about-img"
                         alt="University Enclave Housing">
                </div>
            </div>

            <!-- Right Side Text -->
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Our Mission</h3>
                <p class="text-muted">
                    At University Enclave, our mission is to provide high-quality, secure, and sustainable housing communities.
                    We focus on modern architecture, premium amenities, and vibrant neighborhoods that foster comfort and convenience.
                </p>

                <h3 class="fw-bold mb-3 mt-4">Our Vision</h3>
                <p class="text-muted">
                    To create thriving residential spaces where families, professionals, and students live in harmony,
                    enjoying safety, innovation, and modern living standards.
                </p>

                <h3 class="fw-bold mb-3 mt-4">Why Choose Us?</h3>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        Prime locations near universities and commercial hubs
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        Modern architecture and smart living solutions
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        24/7 security and gated community
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        Green parks and recreational facilities
                    </li>
                </ul>

                <a href="/contact" class="btn btn-warning mt-3 px-4 py-2 shadow-sm">
                    Learn More
                </a>
            </div>
        </div>
    </div>

    <!-- Custom Styling -->
    <style>
        /* Image Wrapper */
        .about-img-wrapper {
            overflow: hidden;
            border-radius: 20px;
        }

        /* Image Animation */
        .about-img {
            transition: transform 0.6s ease, box-shadow 0.4s ease;
        }

        /* Hover Effect */
        .about-img-wrapper:hover .about-img {
            transform: scale(1.08);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        /* Fade-in Animation */
        .about-img {
            animation: fadeInUp 1.2s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</section>

<section class="py-5 text-white position-relative overflow-hidden"
        style="background: linear-gradient(120deg, #141414, #2c2c2c, #1f1f1f);">

    <div class="container text-center position-relative">

        <h2 class="fw-bold display-6 mb-3 animate-text">
            Ready to Find Your Dream Home?
        </h2>

        <p class="mb-4 lead text-light opacity-75 animate-text delay-1">
            Join University Enclave today and experience modern living at its finest
            with comfort, security, and elegance.
        </p>

        <a href="{{ route('contact') }}"
           class="btn btn-warning btn-lg px-5 py-3 fw-semibold shadow-lg cta-btn animate-text delay-2">
            Contact Us
        </a>

    </div>

    <div class="cta-glow"></div>

    <style>
        .cta-glow {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,192,64,0.15) 0%, transparent 70%);
            animation: rotateGlow 15s linear infinite;
        }

        @keyframes rotateGlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Button Hover Effect */
        .cta-btn {
            transition: all 0.4s ease;
            border-radius: 50px;
        }

        .cta-btn:hover {
            background-color: #f0c040;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }

        /* Text Fade + Slide Animation */
        .animate-text {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1s ease forwards;
        }

        .delay-1 { animation-delay: 0.3s; }
        .delay-2 { animation-delay: 0.6s; }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</section>
@endsection
