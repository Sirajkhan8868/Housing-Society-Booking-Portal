@extends('layouts.app')

@section('content')
<section class="d-flex align-items-center position-relative overflow-hidden"
         style="min-height: 95vh;">

    <!-- Background Video -->
   <img src="https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=1920&q=80"
     class="position-absolute top-0 start-0 w-100 h-100"
     style="object-fit: cover; z-index: -1;"
     alt="Hero Background">

    <!-- Optional Dark Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: rgba(0,0,0,0.2); z-index: 0;"></div>


    <!-- Dark Overlay -->
    <div class="position-absolute w-100 h-100"
         style="background: rgba(0, 0, 0, 0.65); z-index: 1; top: 0; left: 0;">
    </div>

    <!-- Content -->
    <div class="container py-5 position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center text-white">

                <div class="animate-top">
                    <span class="badge mb-3 px-3 py-2 text-uppercase fw-bold shadow"
                          style="letter-spacing: 2px; background-color:#D4A017; color: #fff;">
                        Premium Living
                    </span>
                </div>

                <h1 class="display-2 fw-bold mb-4 animate-middle"
                    style="text-shadow: 2px 2px 15px rgba(0, 0, 0, 0.8); line-height: 1.2;">
                    Find Your <span style="color:#E3B651;">Dream Home</span>
                    <br class="d-none d-md-block">
                    In Our <span style="color:#D4A017;">Exclusive Society</span>
                </h1>

                <p class="lead mb-5 mx-auto animate-bottom"
                   style="max-width: 700px; font-size: 1.3rem; text-shadow: 1px 1px 10px rgba(0,0,0,0.8);">
                    Experience luxury, security, and comfort.
                    Join hundreds of families who have already found their perfect sanctuary
                    with our seamless booking portal.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 animate-buttons">

                    <a href="{{ route('services') }}"
                       class="btn custom-btn btn-lg px-5 py-3 fw-bold shadow-lg animated-btn" style="background-color: #D4A017" >
                        <span>Explore Services</span>
                    </a>

                    <a href="#contact"
                       class="btn custom-outline-btn btn-lg px-5 py-3 fw-bold shadow-sm animated-btn" style="border: 2px solid yellow; text-white">
                        <span>Contact Sales</span>
                    </a>

                </div>

            </div>
        </div>
    </div>

    <!-- Bottom Wave -->
    <div class="position-absolute bottom-0 start-0 w-100 overflow-hidden"
         style="line-height: 0; transform: rotate(180deg); z-index: 2;">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none"
             style="display: block; width: calc(100% + 1.3px); height: 60px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,
            168.19-17.73,250.45-.39C823.78,31,906.67,72,
            985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,
            600.21,0,0,0,321.39,56.44Z" fill="#FFFFFF"></path>
        </svg>
    </div>

    <!-- CSS -->
    <style>

    /* Entrance Animations (Slow + Repeat) */

    @keyframes fadeInDown {
        0%   { opacity: 0; transform: translateY(-60px); }
        30%  { opacity: 1; transform: translateY(0); }
        70%  { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-60px); }
    }

    @keyframes zoomIn {
        0%   { opacity: 0; transform: scale(0.85); }
        30%  { opacity: 1; transform: scale(1); }
        70%  { opacity: 1; transform: scale(1); }
        100% { opacity: 0; transform: scale(0.85); }
    }

    @keyframes fadeInUp {
        0%   { opacity: 0; transform: translateY(60px); }
        30%  { opacity: 1; transform: translateY(0); }
        70%  { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(60px); }
    }

    /* Apply Slow Infinite Loop (6s for smooth feel) */

    .animate-top {
        animation: fadeInDown 6s ease-in-out infinite;
    }

    .animate-middle {
        animation: zoomIn 6s ease-in-out infinite;
        animation-delay: 1s;
    }

    .animate-bottom {
        animation: fadeInUp 6s ease-in-out infinite;
        animation-delay: 2s;
    }

    .animate-buttons {
        animation: fadeInUp 6s ease-in-out infinite;
        animation-delay: 3s;
    }

</style>
</section>


<style>
    .animate-left {
        animation: slideLeft 8s ease-in-out infinite;
    }

    @keyframes slideLeft {
        0% {
            transform: translateX(-450px);
        }
        50% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-450px);
        }
    }
</style>

<section id="about" class="py-5 bg-white">
    <div class="container py-md-5">
        <div class="row align-items-center g-5">

            <!-- Left Image -->
            <div class="col-lg-6">
                <div class="position-relative animate-left">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80"
                         class="img-fluid rounded-4 shadow-lg"
                         alt="Luxury Housing Society"
                         style="min-height: 600px; object-fit: cover; width: 100%;">

                    <!-- Overlay Info Box -->
                    <div class="position-absolute bottom-0 start-0 text-white p-4 rounded-4 shadow-lg d-none d-md-block"
                         style="transform: translate(-15%, -20%); background-color:#D4A017">
                        <div class="text-center">
                            <h3 class="fw-bold mb-0">10+</h3>
                            <p class="small mb-0 text-uppercase fw-semibold" style="letter-spacing: 1px;">
                                Years Success
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Text (Same as Your Code) -->
            <div class="col-lg-6">
                <div class="ps-lg-3">
                    <h6 class="fw-bold text-uppercase mb-2 fs-5" style="letter-spacing: 2px; color:#D4A017">
                        Who We Are
                    </h6>
                    <h2 class="display-5 fw-bold mb-4" style="color: #17181b;">
                        Building Your Dreams <br> Into Reality
                    </h2>

                    <p class="lead text-muted mb-4">
                        We provide fully equipped apartments and houses in modern societies
                        with top-notch amenities. Our focus is on creating a safe, vibrant,
                        and luxurious community for your family.
                    </p>

                    <div class="row g-3 mb-5">
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 shadow-sm border-start border-warning  border-4 bg-light">
                                <i class="bi bi-shield-check fs-3 me-3" style="color: #D4A017"></i>
                                <span class="fw-bold text-dark">
                                    24/7 High-Tech Security & Surveillance
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 shadow-sm border-start border-warning border-4 bg-light">
                                <i class="bi bi-building-up fs-3 me-3" style="color: #D4A017"></i>
                                <span class="fw-bold text-dark">
                                    World-Class Modern Infrastructure
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 shadow-sm border-start border-warning border-4 bg-light">
                                <i class="bi bi-tree fs-3 me-3" style="color: #D4A017"></i>
                                <span class="fw-bold text-dark">
                                    Lush Green Parks & Recreational Zones
                                </span>
                            </div>
                        </div>
                    </div>
                    <a href="#contact"
                       style="background-color: #D4A017; color:#fff"
                       class="btn px-5 py-3 rounded-pill fw-bold shadow">
                        Read More About Us
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- 3. Services Section -->
<style>
    .service-card {
        border-radius: 20px;
        transition: all 0.3s ease-in-out;
        padding: 30px 20px;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        background-color: #ffffff;
    }

    .service-icon {
        font-size: 45px;
        color: #D4A017;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .service-card:hover .service-icon {
        transform: scale(1.2);
        color: #465264;
    }
</style>

<section id="services" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 fs-2" style="color: #D4A017">Our Services</h2>
        <div class="mx-auto mb-4" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
        <p class="text-muted mb-5 fs-5">We provide complete real estate solutions for your comfort.</p>

        <div class="row g-4">

            <!-- Service 1 -->
            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-house-door service-icon"></i>
                        <h5 class="fw-bold">Property Booking</h5>
                        <p class="text-muted">
                            Easily book your dream house online with our secure and fast booking system.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-tools service-icon"></i>
                        <h5 class="fw-bold">Maintenance</h5>
                        <p class="text-muted">
                            Regular property maintenance to keep your home in excellent condition.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-people service-icon"></i>
                        <h5 class="fw-bold">Community Events</h5>
                        <p class="text-muted">
                            Organizing engaging events and activities to build a strong community.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 4. Featured Properties Section -->
<style>
    /* Existing styles are kept */
    .property-card {
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease-in-out;
    }

    .property-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .property-img {
        height: 250px;
        object-fit: cover;
        transition: 0.4s ease;
    }

    .property-card:hover .property-img {
        transform: scale(1.08);
    }

    .price-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #D4A017;
        color: #fff;
        padding: 6px 15px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 14px;
        z-index: 1;
    }

    .property-card .btn {
        border-radius: 30px;
        transition: 0.3s;
    }

    .property-card .btn:hover {
        transform: scale(1.05);
    }

    /* New Additions */
    .featured-ribbon {
        position: absolute;
        top: 0;
        right: 0;
        background-color: #D4A017;
        color: #fff;
        font-weight: 600;
        padding: 5px 15px;
        border-bottom-left-radius: 10px;
        z-index: 2;
        font-size: 12px;
    }

    .property-specs i {
        margin-right: 5px;
        color: #D4A017;
    }

    .property-specs span {
        margin-right: 15px;
        font-size: 0.9rem;
        color: #555;
    }

    .rating-stars i {
        color: #FFD700;
        font-size: 0.9rem;
    }

    /* Overlay on image hover */
    .property-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.35);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        text-align: center;
        padding: 10px;
    }

    .property-card:hover .property-overlay {
        opacity: 1;
    }

    /* Animated heading underline */
    .heading-underline {
        width: 60px;
        height: 4px;
        background-color: #D4A017;
        margin: 0 auto 1.5rem;
        animation: growLine 1s ease forwards;
    }

    @keyframes growLine {
        from { width: 0; }
        to { width: 60px; }
    }
</style>

<section id="listings" class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-warning fs-2">Featured Properties</h2>
        <div class="heading-underline"></div>
        <p class="text-muted mb-5 fs-5">Explore our handpicked premium properties.</p>

        <div class="row g-4">

            <!-- Property 1 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <span class="price-badge">$120,000</span>
                        <span class="featured-ribbon">Featured</span>
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                             class="card-img-top property-img" alt="Luxury Apartment">
                        <div class="property-overlay">
                            Spacious living area, modern kitchen, balcony with view.
                        </div>
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Luxury Apartment</h5>
                        <div class="property-specs mb-2">
                            <span><i class="bi bi-house-door"></i>2 Bed</span>
                            <span><i class="bi bi-bath"></i>2 Bath</span>
                            <span><i class="bi bi-arrows-fullscreen"></i>1200 sq.ft</span>
                        </div>
                        <div class="rating-stars mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                        </div>
                        <a href="#" class="btn w-100 text-white" style="background-color: #D4A017">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Property 2 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <span class="price-badge">$350,000</span>
                        <span class="featured-ribbon">Featured</span>
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d"
                             class="card-img-top property-img" alt="Modern Villa">
                        <div class="property-overlay">
                            Private garden, garage, and rooftop terrace.
                        </div>
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Modern Villa</h5>
                        <div class="property-specs mb-2">
                            <span><i class="bi bi-house-door"></i>4 Bed</span>
                            <span><i class="bi bi-bath"></i>3 Bath</span>
                            <span><i class="bi bi-arrows-fullscreen"></i>2500 sq.ft</span>
                        </div>
                        <div class="rating-stars mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                        </div>
                        <a href="#" class="btn w-100 text-white" style="background-color: #D4A017">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Property 3 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <span class="price-badge">$120,000</span>
                        <span class="featured-ribbon">Featured</span>
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                             class="card-img-top property-img" alt="Luxury Apartment">
                        <div class="property-overlay">
                            Includes balcony, modern kitchen, and open living space.
                        </div>
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Luxury Apartment</h5>
                        <div class="property-specs mb-2">
                            <span><i class="bi bi-house-door"></i>2 Bed</span>
                            <span><i class="bi bi-bath"></i>2 Bath</span>
                            <span><i class="bi bi-arrows-fullscreen"></i>1200 sq.ft</span>
                        </div>
                        <div class="rating-stars mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                        </div>
                        <a href="#" class="btn w-100 text-white" style="background-color: #D4A017">Book Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 5. Gallery Section -->
<style>
    .gallery-container {
        overflow: hidden;
        width: 100%;
        position: relative;
    }

    .gallery-wrapper {
        display: flex;
        gap: 15px;
        animation: scrollGallery 30s linear infinite;
    }

    .gallery-item {
        flex: 0 0 calc((100% - 45px) / 4); /* 4 images visible + 15px gap x3 */
        position: relative;
        border-radius: 15px;
        height: 220px;
        overflow: hidden;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.4s ease;
        display: block;
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.4s ease;
        color: #fff;
        font-weight: bold;
        font-size: 18px;
        text-align: center;
        padding: 10px;
    }

    .gallery-item:hover .gallery-img {
        transform: scale(1.1);
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    @keyframes scrollGallery {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Responsive for smaller screens */
    @media(max-width: 1200px) {
        .gallery-item { flex: 0 0 calc((100% - 30px) / 3); }
    }

    @media(max-width: 768px) {
        .gallery-item { flex: 0 0 calc((100% - 15px) / 2); }
    }

    @media(max-width: 480px) {
        .gallery-item { flex: 0 0 100%; }
    }
</style>

<section id="gallery" class="bg-light py-5">
    <div class="container">
        <h2 class="fw-bold mb-3 text-center text-warning fs-3">Gallery</h2>
                <div class="mx-auto mb-4" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
        <p class="text-muted mb-5 text-center fs-5">Explore some beautiful views of our properties.</p>

        <div class="gallery-container">
            <div class="gallery-wrapper">
                <!-- 10 Images -->
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Luxury Interior">
                    <div class="gallery-overlay">Luxury Interior</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Modern Villa">
                    <div class="gallery-overlay">Modern Villa</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1599423300746-b62533397364?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Apartment View">
                    <div class="gallery-overlay">Apartment View</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Luxury Exterior">
                    <div class="gallery-overlay">Luxury Exterior</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Modern Villa">
                    <div class="gallery-overlay">Modern Villa</div>
                </div>

                 <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1599423300746-b62533397364?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Apartment View">
                    <div class="gallery-overlay">Apartment View</div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1599423300746-b62533397364?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Apartment View 2">
                    <div class="gallery-overlay">Apartment View 2</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1580587771525-2f27d87f1b32?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Living Room 2">
                    <div class="gallery-overlay">Living Room 2</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Interior 2">
                    <div class="gallery-overlay">Interior 2</div>
                </div>

                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80" class="gallery-img" alt="Villa 2">
                    <div class="gallery-overlay">Villa 2</div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 6. Testimonials Section -->
<section id="testimonials" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-warning">What Our Customers Say</h2>
            <div class="mx-auto mb-3" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
            <p class="text-muted fs-5">Real feedback from our happy clients</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 testimonial-col">
                <div class="testimonial-card">
                    <div class="testimonial-quote">❝</div>
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="testimonial-avatar" alt="John Doe">
                    <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">"Excellent booking experience, very smooth and fast! The whole process was simple and hassle-free."</p>
                    <h6 class="testimonial-name">John Doe</h6>
                    <small class="testimonial-role">Satisfied Customer</small>
                </div>
            </div>

            <div class="col-md-4 testimonial-col">
                <div class="testimonial-card">
                    <div class="testimonial-quote">❝</div>
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="testimonial-avatar" alt="Jane Smith">
                    <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">"Friendly staff and beautiful houses. Highly recommend. Will definitely book again!"</p>
                    <h6 class="testimonial-name">Jane Smith</h6>
                    <small class="testimonial-role">Happy Client</small>
                </div>
            </div>

            <div class="col-md-4 testimonial-col">
                <div class="testimonial-card">
                    <div class="testimonial-quote">❝</div>
                    <img src="https://randomuser.me/api/portraits/men/65.jpg" class="testimonial-avatar" alt="Ali Khan">
                    <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">"Booking my apartment was so easy online. Great service and quick response!"</p>
                    <h6 class="testimonial-name">Ali Khan</h6>
                    <small class="testimonial-role">Verified User</small>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Testimonial Column */
.testimonial-col {
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

/* Hover + Active */
.testimonial-col:hover, .testimonial-active {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

/* Fade-up Animation */
@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animate-fade-up {
    opacity: 0;
    animation: fadeUp 0.8s ease forwards;
}

/* Testimonial Card Base */
.testimonial-card {
    border-radius: 20px;
    background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%);
    padding: 2rem 1.5rem;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    text-align: center;
    overflow: hidden;
    height: 100%;
}

/* Stars */
.testimonial-stars {
    font-size: 1.2rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

/* Avatar */
.testimonial-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 15px;
    border: 3px solid #D4A017;
}

/* Quote */
.testimonial-quote {
    font-size: 2rem;
    color: #D4A017;
    margin-bottom: 10px;
}

/* Name & Role */
.testimonial-name {
    font-weight: 600;
    margin-top: 1rem;
    font-size: 1.05rem;
}
.testimonial-role {
    font-size: 0.85rem;
    color: #888;
}
</style>

<script>
// Select all testimonial columns
const testimonialCols = document.querySelectorAll('.testimonial-col');
let currentIndex = 0;

function triggerAnimation() {
    testimonialCols.forEach(col => {
        col.classList.remove('animate-fade-up', 'testimonial-active');
        // Force reflow to restart animation
        void col.offsetWidth;
    });

    const col = testimonialCols[currentIndex];
    col.classList.add('animate-fade-up', 'testimonial-active');
    currentIndex = (currentIndex + 1) % testimonialCols.length;
}

// Initial animation
triggerAnimation();

// Run every 3 seconds
setInterval(triggerAnimation, 3000);
</script>

<!-- 7. FAQ Section -->
<style>
/* FAQ Section Styling */
#faq {
    background: #f8f9fa;
    padding: 6rem 0;
}

#faq h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 2rem;
}

.accordion-item {
    border: none;
    border-radius: 12px;
    margin-bottom: 1rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.3s ease;
}

.accordion-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.accordion-button {
    background: linear-gradient(135deg, #E3B651, #D4A017);
    color: #fff;
    font-weight: 600;
    font-size: 1.05rem;
    padding: 1rem 1.25rem;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.accordion-button:not(.collapsed) {
    color: #fff;
    background: linear-gradient(135deg, #D4A017, #B58900);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.accordion-button::after {
    filter: invert(1); /* Arrow color white */
}

.accordion-body {
    background: #fff;
    color: #555;
    font-size: 0.95rem;
    line-height: 1.6;
    padding: 1.25rem 1.5rem;
}

@media (max-width: 768px) {
    #faq h2 {
        font-size: 1.8rem;
    }
    .accordion-button {
        font-size: 1rem;
    }
}
</style>

<section id="faq" class="bg-light">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold text-warning">Frequently Asked Questions</h2>
                    <div class="mx-auto mb-3" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                        How do I book a property?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        You can book online through our portal or contact our support team for assistance.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                        What documents are required?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Valid ID, proof of income, and booking confirmation are required to complete the process.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                        Is there any booking fee?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        A minimal booking fee is required to confirm your property, which will be adjusted in the final payment.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                        Can I cancel or reschedule my booking?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, you can cancel or reschedule within the allowed period as per our booking policy.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 8. Pricing / Packages Section -->
<style>
/* Pricing Section */
#pricing {
    background: #f8f9fa;
    padding: 6rem 0;
}

#pricing h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 1rem;
}

#pricing p {
    font-size: 1rem;
    color: #6c757d;
    margin-bottom: 3rem;
}

/* Card Styling */
.pricing-card {
    border-radius: 20px;
    position: relative;
    padding: 2rem 1.5rem;
    background: #fff;
    transition: all 0.4s ease;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

.pricing-card:hover {
    transform: translateY(-12px) scale(1.03);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* Highlight Popular Plan */
.popular-badge {
    position: absolute;
    top: -10px;
    right: -10px;
    background: linear-gradient(135deg, #E3B651, #D4A017);
    color: #fff;
    font-size: 0.8rem;
    padding: 6px 12px;
    border-radius: 50px;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Plan Title & Price */
.pricing-card h4 {
    font-weight: 700;
    color: #333;
}

.pricing-card h2 {
    font-size: 2rem;
    font-weight: 700;
    color: #E3B651;
    margin: 1rem 0;
}

.pricing-card h2 span {
    font-size: 0.9rem;
    color: #6c757d;
}

/* Features List */
.pricing-card ul {
    list-style: none;
    padding: 0;
    margin-bottom: 2rem;
}

.pricing-card ul li {
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
    color: #555;
}

.pricing-card ul li::before {
    content: "✔";
    color: #E3B651;
    margin-right: 8px;
}

/* Buttons */
.pricing-card .btn {
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    padding: 0.75rem 1.25rem;
}

.pricing-card .btn:hover {
    transform: scale(1.05);
}

/* Popular Plan Button */
.pricing-card.popular .btn {
    background: linear-gradient(135deg, #E3B651, #D4A017);
    color: #fff;
    border: none;
}

.pricing-card.popular .btn:hover {
    transform: scale(1.08);
    box-shadow: 0 10px 30px rgba(212,160,23,0.4);
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    #pricing h2 {
        font-size: 1.8rem;
    }
    .pricing-card h2 {
        font-size: 1.5rem;
    }
}
</style>

<section id="pricing" class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-warning">Our Packages</h2>
                            <div class="mx-auto mb-3" style="width: 60px; height: 4px; background-color: #D4A017;"></div>

        <p class="text-muted mb-5 fs-5">Choose the perfect plan that fits your needs.</p>

        <div class="row g-4">

            <!-- Standard -->
            <div class="col-md-4">
                <div class="card pricing-card shadow-sm h-100 p-4">
                    <h4 class="fw-bold">Standard</h4>
                    <h2>$500<span>/month</span></h2>
                    <ul>
                        <li>Basic Property Listing</li>
                        <li>Email Support</li>
                        <li>Limited Marketing</li>
                    </ul>
                    <a href="#" class="btn btn-outline-warning w-100">Book Now</a>
                </div>
            </div>

            <!-- Premium (Most Popular) -->
            <div class="col-md-4">
                <div class="card pricing-card shadow-lg h-100 p-4 popular">
                    <span class="popular-badge">Most Popular</span>
                    <h4 class="fw-bold">Premium</h4>
                    <h2>$1000<span>/month</span></h2>
                    <ul>
                        <li>Featured Property Listing</li>
                        <li>Priority Support</li>
                        <li>Advanced Marketing</li>
                        <li>Social Media Promotion</li>
                    </ul>
                    <a href="#" class="btn w-100">Book Now</a>
                </div>
            </div>

            <!-- Luxury -->
            <div class="col-md-4">
                <div class="card pricing-card shadow-sm h-100 p-4">
                    <h4 class="fw-bold">Luxury</h4>
                    <h2>$2000<span>/month</span></h2>
                    <ul>
                        <li>Unlimited Listings</li>
                        <li>24/7 Dedicated Support</li>
                        <li>Full Marketing Campaign</li>
                        <li>Homepage Featured</li>
                        <li>Video Promotion</li>
                    </ul>
                    <a href="#" class="btn btn-outline-warning w-100">Book Now</a>
                </div>
            </div>

        </div>
    </div>
</section>
<style>
/* Team Section */
#team {
    background: #f8f9fa;
    padding: 6rem 0;
    overflow: hidden;
}

/* Scroll Container */
.team-row {
    display: flex;
    gap: 2rem;
    animation: scrollTeam 20s linear infinite;
}

/* Team Card */
.team-card {
    flex: 0 0 22%; /* 4 per view */
    border-radius: 20px;
    transition: all 0.4s ease;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding-top: 5rem;
    background: #fff;
    position: relative;
}

.team-card:hover {
    transform: translateY(-12px) scale(1.03);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* Team Image */
.team-img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border: 5px solid #fff;
    margin-top: -75px;
    border-radius: 50%;
    transition: transform 0.4s ease;
}

.team-card:hover .team-img {
    transform: scale(1.1);
}

/* Name & Role */
.team-card h5 {
    font-weight: 700;
    margin-top: 1rem;
    color: #333;
}

.team-card p.text-primary {
    font-weight: 600;
    color: #E3B651;
    margin-bottom: 0.5rem;
}

.team-card p.small {
    font-size: 0.85rem;
    color: #6c757d;
}

/* Scroll Animation */
@keyframes scrollTeam {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); } /* adjust depending on number of cards */
}

/* Responsive */
@media (max-width: 1200px) { .team-card { flex: 0 0 28%; } }
@media (max-width: 992px) { .team-card { flex: 0 0 40%; } }
@media (max-width: 576px) { .team-card { flex: 0 0 70%; } }
</style>

<section id="team" class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3 text-warning">Meet Our Team</h2>
            <div class="mx-auto mb-3" style="width: 60px; height: 4px; background-color: #D4A017;"></div>

        <p class="text-muted mb-5">Our experienced professionals are here to serve you better.</p>

        <div class="team-row">

            <!-- Duplicate Cards for Infinite Scroll -->
            <div class="card team-card">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a" class="team-img" alt="Fatima Noor">
                </div>
                <div class="card-body">
                    <h5>Fatima Noor</h5>
                    <p class="text-warning">Marketing Specialist</p>
                    <p class="small">Creating strategies to showcase properties effectively.</p>
                </div>
            </div>

            <div class="card team-card">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a6" class="team-img" alt="Sara Khan">
                </div>
                <div class="card-body">
                    <h5>Sara Khan</h5>
                    <p class="text-warning">Customer Support</p>
                    <p class="small">Ensuring smooth communication and client satisfaction.</p>
                </div>
            </div>

            <div class="card team-card">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e" class="team-img" alt="Usman Riaz">
                </div>
                <div class="card-body">
                    <h5>Usman Riaz</h5>
                    <p class="text-warning">Sales Executive</p>
                    <p class="small">Helping clients find their dream properties efficiently.</p>
                </div>
            </div>

            <div class="card team-card">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a" class="team-img" alt="Fatima Noor">
                </div>
                <div class="card-body">
                    <h5>Fatima Noor</h5>
                    <p class="text-warning">Marketing Specialist</p>
                    <p class="small">Creating strategies to showcase properties effectively.</p>
                </div>
            </div>

            <!-- Duplicate again for smooth infinite scroll -->
            <div class="card team-card">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a6" class="team-img" alt="Sara Khan">
                </div>
                <div class="card-body">
                    <h5>Sara Khan</h5>
                    <p class="text-warning">Customer Support</p>
                    <p class="small">Ensuring smooth communication and client satisfaction.</p>
                </div>
            </div>

            <div class="card team-card">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e" class="team-img" alt="Usman Riaz">
                </div>
                <div class="card-body">
                    <h5>Usman Riaz</h5>
                    <p class="text-warning">Sales Executive</p>
                    <p class="small">Helping clients find their dream properties efficiently.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 10. Contact Section -->
<style>
/* Contact Section Base */
#contact {
    background: #f8f9fa;
    padding: 6rem 0;
}

/* Card Styling */
.contact-card {
    border-radius: 20px;
    background: #fff;
    padding: 3rem 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

/* Hover Effect */
.contact-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
}

/* Card Heading */
.contact-card h2 {
    color: #333;
    font-weight: 700;
    margin-bottom: 2rem;
    position: relative;
}

.contact-card h2::after {
    content: "";
    width: 60px;
    height: 3px;
    background: #E3B651;
    display: block;
    margin: 0.5rem auto 0;
    border-radius: 3px;
}

/* Form Group with Icons */
.input-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.input-group i {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #E3B651;
    font-size: 1.2rem;
    transition: color 0.3s ease;
    pointer-events: none;
}

.input-group input,
.input-group textarea {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 40px;
    border-radius: 12px;
    border: 1px solid #ddd;
    transition: all 0.2s ease;
}

.input-group input:focus,
.input-group textarea:focus {
    border-color: #E3B651;
    box-shadow: 0 0 10px rgba(227,182,81,0.4);
    outline: none;
}

.input-group input:focus + i,
.input-group textarea:focus + i {
    color: #D4A017;
}

/* Button Styling */
.contact-card .btn {
    border-radius: 30px;
    background: linear-gradient(135deg, #E3B651, #D4A017);
    color: #fff;
    font-weight: 600;
    padding: 0.75rem;
    transition: all 0.3s ease;
    display: inline-block;
}

.contact-card .btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 12px 25px rgba(212,160,23,0.4);
}

/* Optional Fade-in Animation */
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animate-fade-up {
    opacity: 0;
    animation: fadeInUp 1s ease forwards;
}
</style>

<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="contact-card shadow-lg animate-fade-up" style="animation-delay: 0.3s;">
                    <h2 class="text-center text-warning">Contact Us</h2>

                    <form>
                        <!-- Name -->
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Full Name" required>
                            <i class="fas fa-user"></i>
                        </div>

                        <!-- Email -->
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                            <i class="fas fa-envelope"></i>
                        </div>

                        <!-- Message -->
                        <div class="input-group">
                            <textarea class="form-control" rows="5" placeholder="Write your message..." required></textarea>
                        </div>

                        <button type="submit" class="btn w-100 fw-semibold">
                            Send Message
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Font Awesome Icons CDN (Required for icons) -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!--maps-->
<section id="location" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-4 fw-bold">Our Location</h2>
        <iframe src="https://maps.google.com/maps?q=lahore&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<!-- 12. Newsletter / CTA Section -->
<section id="newsletter" class="bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="mb-3 fw-bold animate-fade-up">Subscribe for the Latest Updates</h2>
        <p class="mb-4 lead animate-fade-up" style="animation-delay: 0.2s;">
            Stay informed about new property listings and exclusive offers.
        </p>
        <form class="row justify-content-center g-2 animate-fade-up" style="animation-delay: 0.4s;">
            <div class="col-md-6 col-sm-8 position-relative">
                <i class="fas fa-envelope newsletter-icon"></i>
                <input type="email" class="form-control form-control-lg rounded-pill ps-5" placeholder="Enter your email" required>
            </div>
            <div class="col-auto">
                <button class="btn btn-light btn-lg rounded-pill px-4 newsletter-btn" type="submit">
                    Subscribe
                </button>
            </div>
        </form>

    </div>
</section>

<!-- Font Awesome Icons CDN -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
/* Newsletter Section Base */
#newsletter {
    background: linear-gradient(135deg, #E3B651, #D4A017);
    position: relative;
    overflow: hidden;
}

/* Fade-up Animation */
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animate-fade-up {
    opacity: 0;
    animation: fadeInUp 0.8s ease forwards;
}

/* Input with icon */
.newsletter-icon {
    position: absolute;
    top: 50%;
    left: 20px;
    transform: translateY(-50%);
    color: #E3B651;
    font-size: 1.3rem;
    transition: all 0.3s ease;
}

input.form-control:focus + .newsletter-icon {
    color: #fff;
}

/* Input styling */
#newsletter input.form-control {
    padding-left: 45px;
    border-radius: 50px;
    border: none;
    height: 55px;
    transition: all 0.3s ease;
}

#newsletter input.form-control:focus {
    box-shadow: 0 0 10px rgba(255,255,255,0.6);
    outline: none;
}

/* Subscribe Button */
.newsletter-btn {
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    color: #D4A017;
}

/* Responsive */
@media (max-width: 576px) {
    #newsletter input.form-control {
        margin-bottom: 10px;
    }
}
</style>


@endsection
