@extends('layouts.app')

@section('content')
<!-- About Us Section -->
<section class="py-5 bg-light">
    <div class="container">
        <!-- Section Heading -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">About University Enclave</h2>
            <p class="lead text-muted">Modern housing solutions designed for your comfort and lifestyle.</p>
        </div>

        <!-- About Content -->
        <div class="row align-items-center">
            <!-- Left Side Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                     class="img-fluid rounded-4 shadow-lg"
                     alt="University Enclave Housing"
                     style="object-fit: cover; width: 100%; min-height: 400px;">
            </div>

            <!-- Right Side Text -->
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Our Mission</h3>
                <p>
                    At University Enclave, our mission is to provide high-quality, secure, and sustainable housing communities.
                    We focus on modern architecture, excellent amenities, and a vibrant neighborhood that fosters comfort and convenience.
                </p>

                <h3 class="fw-bold mb-3 mt-4">Our Vision</h3>
                <p>
                    To create thriving residential spaces where families, professionals, and students can live in harmony,
                    with a strong sense of community, safety, and modern living standards.
                </p>

                <h3 class="fw-bold mb-3 mt-4">Why Choose Us?</h3>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Prime locations near universities and commercial hubs</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Modern architecture and smart living solutions</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>24/7 security and gated community</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Green spaces, parks, and recreational facilities</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 text-white" style="background: linear-gradient(90deg, #1c1c1c, #333);">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">Ready to Find Your Dream Home?</h3>
        <p class="mb-4">Join University Enclave today and experience modern living at its best.</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg shadow">Contact Us</a>
    </div>
</section>
@endsection
