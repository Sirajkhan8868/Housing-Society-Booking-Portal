@extends('layouts.app')

@section('content')
<section class="d-flex align-items-center position-relative overflow-hidden" style="min-height: 90vh;">

    <video autoplay muted loop playsinline
       class="position-absolute w-100 h-100"
       style="object-fit: cover; z-index: 0; top: 0; left: 0;">
    <source src="https://assets.mixkit.co/videos/preview/mixkit-modern-apartment-with-large-windows-39755-large.mp4" type="video/mp4">
</video>

    <div class="position-absolute w-100 h-100" style="background: rgba(0, 0, 0, 0.6); z-index: 1; top: 0; left: 0;"></div>

    <div class="container py-5 position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center text-white">

                <div class="animate-top">
                    <span class="badge mb-3 px-3 py-2 text-uppercase fw-bold shadow"
                          style="letter-spacing: 2px; background-color:#D4A017; color: #fff;">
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
                    Experience <span>luxury</span>, <span>security</span>, and <span>comfort</span>.
                    Join hundreds of families who have already found their perfect sanctuary
                    with our seamless booking portal.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 animate-buttons">
                    <!-- Primary Button -->
                    <a href="{{ route('services') }}" class="btn custom-btn btn-lg px-5 py-3 fw-bold shadow-lg">
                        Explore Services
                    </a>

                    <a href="#contact" class="btn custom-outline-btn btn-lg px-5 py-3 fw-bold shadow-sm">
                        Contact Sales
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Bottom Wave SVG (To blend into the next section) -->
    <div class="position-absolute bottom-0 start-0 w-100 overflow-hidden" style="line-height: 0; transform: rotate(180deg); z-index: 2;">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="position: relative; display: block; width: calc(100% + 1.3px); height: 50px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#FFFFFF"></path>
        </svg>
    </div>

    <style>
        /* Smooth CSS Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.95); }
            to   { opacity: 1; transform: scale(1); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Animation classes with staggered delays for a neat entrance effect */
        .animate-top {
            animation: fadeInDown 1s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        .animate-middle {
            opacity: 0;
            animation: zoomIn 1.2s cubic-bezier(0.25, 1, 0.5, 1) forwards;
            animation-delay: 0.3s;
        }

        .animate-bottom {
            opacity: 0;
            animation: fadeInUp 1s cubic-bezier(0.25, 1, 0.5, 1) forwards;
            animation-delay: 0.6s;
        }

        .animate-buttons {
            opacity: 0;
            animation: fadeInUp 1s cubic-bezier(0.25, 1, 0.5, 1) forwards;
            animation-delay: 0.9s;
        }

        /* Primary Button */
        .custom-btn {
            background: linear-gradient(135deg, #E3B651, #D4A017);
            color: white;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: none;
        }

        .custom-btn:hover {
            background: linear-gradient(135deg, #D4A017, #B58900);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(212, 160, 23, 0.4) !important;
            color: white;
        }

        /* Secondary Outline Button */
        .custom-outline-btn {
            border: 2px solid white;
            color: white;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .custom-outline-btn:hover {
            background: white;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 255, 255, 0.3) !important;
        }
    </style>
</section>


<section id="about" class="py-5 bg-white">
    <div class="container py-md-5">
        <div class="row align-items-center g-5">

            <!-- Left Image -->
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                         class="img-fluid rounded-4 shadow-lg"
                         alt="Modern Housing Society"
                         style="min-height: 450px; object-fit: cover; width: 100%;">

                    <!-- Overlay Info Box -->
                    <div class="position-absolute bottom-0 start-0 text-white p-4 rounded-4 shadow-lg d-none d-md-block" style="transform: translate(-15%, -20%); background-color:#D4A017">
                        <div class="text-center">
                            <h3 class="fw-bold mb-0">10+</h3>
                            <p class="small mb-0 text-uppercase fw-semibold" style="letter-spacing: 1px;">Years Success</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Text -->
            <div class="col-lg-6">
                <div class="ps-lg-3">
                    <h6 class="fw-bold text-uppercase mb-2" style="letter-spacing: 2px; color:#D4A017">Who We Are</h6>
                    <h2 class="display-5 fw-bold mb-4" style="color: #17181b;">Building Your Dreams <br> Into Reality</h2>

                    <p class="lead text-muted mb-4">
                        We provide fully equipped apartments and houses in modern societies with top-notch amenities. Our focus is on creating a safe, vibrant, and luxurious community for your family.
                    </p>

                    <div class="row g-3 mb-5">
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 shadow-sm border-start border-primary border-4 bg-light">
                                <i class="bi bi-shield-check text-primary fs-3 me-3"></i>
                                <span class="fw-bold text-dark">24/7 High-Tech Security & Surveillance</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 shadow-sm border-start border-primary border-4 bg-light">
                                <i class="bi bi-building-up text-primary fs-3 me-3"></i>
                                <span class="fw-bold text-dark">World-Class Modern Infrastructure</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 shadow-sm border-start border-primary border-4 bg-light">
                                <i class="bi bi-tree text-primary fs-3 me-3"></i>
                                <span class="fw-bold text-dark">Lush Green Parks & Recreational Zones</span>
                            </div>
                        </div>
                    </div>

                    <a href="#contact" style="background-color: #D4A017; color:#fff" class="btn px-5 py-3 rounded-pill fw-bold shadow">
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
        color: #0b5ed7;
    }
</style>

<section id="services" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Our Services</h2>
        <p class="text-muted mb-5">We provide complete real estate solutions for your comfort.</p>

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
</style>

<section id="listings" class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Featured Properties</h2>
        <p class="text-muted mb-5">Explore our handpicked premium properties.</p>

        <div class="row g-4">

            <!-- Property 1 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <span class="price-badge">$120,000</span>
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                             class="card-img-top property-img" alt="Luxury Apartment">
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Luxury Apartment</h5>
                        <p class="text-muted">2 Bed • 2 Bath • Spacious Living Area</p>
                        <!-- Fixed "btn btn" class duplication -->
                        <a href="#" class="btn w-100 text-white" style="background-color: #D4A017">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Property 2 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <span class="price-badge">$350,000</span>
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d"
                             class="card-img-top property-img" alt="Modern Villa">
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Modern Villa</h5>
                        <p class="text-muted">4 Bed • 3 Bath • Private Garden & Garage</p>
                        <a href="#" class="btn w-100 text-white" style="background-color: #D4A017">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Property 3 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <span class="price-badge">$120,000</span>
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                             class="card-img-top property-img" alt="Luxury Apartment">
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Luxury Apartment</h5>
                        <p class="text-muted">2 Bed • 2 Bath • Spacious Living Area</p>
                        <a href="#" class="btn w-100 text-white" style="background-color: #D4A017">Book Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 5. Gallery Section -->
<style>
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
    }

    .gallery-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: 0.4s ease;
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.4s ease;
        color: #fff;
        font-weight: bold;
        font-size: 18px;
    }

    .gallery-item:hover .gallery-img {
        transform: scale(1.1);
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
</style>

<section id="gallery" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Gallery</h2>
        <p class="text-muted mb-5">Explore some beautiful views of our properties.</p>

        <div class="row g-4">

            <!-- Image 1 -->
            <div class="col-md-3 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                         class="gallery-img" alt="Luxury Interior">
                    <div class="gallery-overlay">Luxury Interior</div>
                </div>
            </div>

            <!-- Image 2 -->
            <div class="col-md-3 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d"
                         class="gallery-img" alt="Modern Villa">
                    <div class="gallery-overlay">Modern Villa</div>
                </div>
            </div>

            <!-- Image 3 -->
            <div class="col-md-3 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <img src="https://images.unsplash.com/photo-1599423300746-b62533397364"
                         class="gallery-img" alt="Apartment View">
                    <div class="gallery-overlay">Apartment View</div>
                </div>
            </div>

            <!-- Image 4 -->
            <div class="col-md-3 col-sm-6">
                <div class="gallery-item shadow-sm">
                    <img src="https://images.unsplash.com/photo-1599423300746-b62533397364"
                         class="gallery-img" alt="Apartment View">
                    <div class="gallery-overlay">Apartment View</div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 6. Testimonials Section -->
<style>
    .testimonial-card {
        border-radius: 15px;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
</style>

<section id="testimonials" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Customers Say</h2>
            <p class="text-muted">Real feedback from our happy clients</p>
        </div>

        <div class="row g-4">

            <!-- Testimonial 1 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">
                        "Excellent booking experience, very smooth and fast!
                        The whole process was simple and hassle-free."
                    </p>
                    <h6 class="fw-bold mb-0">John Doe</h6>
                    <small class="text-muted">Satisfied Customer</small>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">
                        "Friendly staff and beautiful houses. Highly recommend.
                        Will definitely book again!"
                    </p>
                    <h6 class="fw-bold mb-0">Jane Smith</h6>
                    <small class="text-muted">Happy Client</small>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">
                        "Booking my apartment was so easy online.
                        Great service and quick response!"
                    </p>
                    <h6 class="fw-bold mb-0">Ali Khan</h6>
                    <small class="text-muted">Verified User</small>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 7. FAQ Section -->
<section id="faq" class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        How do I book a property?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">You can book online through our portal or contact our support team.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        What documents are required?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Valid ID, proof of income, and booking confirmation are required.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Pricing / Packages Section -->
<style>
    .pricing-card {
        border-radius: 20px;
        transition: all 0.3s ease-in-out;
    }

    .pricing-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .popular-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #ffc107;
        color: #000;
        font-size: 12px;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: bold;
    }

    .pricing-card .btn {
        border-radius: 30px;
        transition: 0.3s;
    }

    .pricing-card .btn:hover {
        transform: scale(1.05);
    }
</style>

<section id="pricing" class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Our Packages</h2>
        <p class="text-muted mb-5">Choose the perfect plan that fits your needs.</p>

        <div class="row g-4">

            <!-- Standard -->
            <div class="col-md-4">
                <div class="card pricing-card shadow-sm h-100 p-4">
                    <h4 class="fw-bold">Standard</h4>
                    <h2 class="text-primary my-3">$500<span class="fs-6">/month</span></h2>
                    <ul class="list-unstyled text-muted mb-4">
                        <li>✔ Basic Property Listing</li>
                        <li>✔ Email Support</li>
                        <li>✔ Limited Marketing</li>
                    </ul>
                    <a href="#" class="btn btn-outline-primary w-100">Book Now</a>
                </div>
            </div>

            <!-- Premium (Highlighted) -->
            <div class="col-md-4">
                <div class="card pricing-card shadow-lg h-100 p-4 position-relative border-primary">
                    <span class="popular-badge">Most Popular</span>
                    <h4 class="fw-bold">Premium</h4>
                    <h2 class="text-primary my-3">$1000<span class="fs-6">/month</span></h2>
                    <ul class="list-unstyled text-muted mb-4">
                        <li>✔ Featured Property Listing</li>
                        <li>✔ Priority Support</li>
                        <li>✔ Advanced Marketing</li>
                        <li>✔ Social Media Promotion</li>
                    </ul>
                    <a href="#" class="btn btn-primary w-100">Book Now</a>
                </div>
            </div>

            <!-- Luxury -->
            <div class="col-md-4">
                <div class="card pricing-card shadow-sm h-100 p-4">
                    <h4 class="fw-bold">Luxury</h4>
                    <h2 class="text-primary my-3">$2000<span class="fs-6">/month</span></h2>
                    <ul class="list-unstyled text-muted mb-4">
                        <li>✔ Unlimited Listings</li>
                        <li>✔ 24/7 Dedicated Support</li>
                        <li>✔ Full Marketing Campaign</li>
                        <li>✔ Homepage Featured</li>
                        <li>✔ Video Promotion</li>
                    </ul>
                    <a href="#" class="btn btn-outline-primary w-100">Book Now</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 9. Team Section -->
<style>
    .team-card {
        transition: all 0.3s ease-in-out;
        border-radius: 20px;
    }

    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .team-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 5px solid #fff;
        margin-top: -75px;
    }
</style>

<section id="team" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Meet Our Team</h2>
        <p class="text-muted mb-5">Our experienced professionals are here to serve you better.</p>

        <div class="row g-4 pt-5">

            <!-- Team Member 1 -->
            <div class="col-md-3 col-sm-6">
                <div class="card team-card shadow-sm pt-5">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a"
                             class="rounded-circle team-img" alt="Fatima Noor">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">Fatima Noor</h5>
                        <p class="text-primary">Marketing Specialist</p>
                        <p class="small text-muted">Creating strategies to showcase properties effectively.</p>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-md-3 col-sm-6">
                <div class="card team-card shadow-sm pt-5">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a6"
                             class="rounded-circle team-img" alt="Sara Khan">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">Sara Khan</h5>
                        <p class="text-primary">Customer Support</p>
                        <p class="small text-muted">Ensuring smooth communication and client satisfaction.</p>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-md-3 col-sm-6">
                <div class="card team-card shadow-sm pt-5">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e"
                             class="rounded-circle team-img" alt="Usman Riaz">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">Usman Riaz</h5>
                        <p class="text-primary">Sales Executive</p>
                        <p class="small text-muted">Helping clients find their dream properties efficiently.</p>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="col-md-3 col-sm-6">
                <div class="card team-card shadow-sm pt-5">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a"
                             class="rounded-circle team-img" alt="Fatima Noor">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">Fatima Noor</h5>
                        <p class="text-primary">Marketing Specialist</p>
                        <p class="small text-muted">Creating strategies to showcase properties effectively.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 10. Contact Section -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card shadow-lg border-0 rounded-4 p-4">
                    <h2 class="text-center mb-4 fw-bold">Contact Us</h2>

                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control rounded-3" placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control rounded-3" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Message</label>
                            <textarea class="form-control rounded-3" rows="5" placeholder="Write your message..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold py-2">
                            Send Message
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

<!-- 11. Location / Map Section -->
<section id="location" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-4 fw-bold">Our Location</h2>
        <iframe src="https://maps.google.com/maps?q=lahore&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<!-- 12. Newsletter / CTA Section -->
<section id="newsletter" class="bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="mb-3 fw-bold">Subscribe for the Latest Updates</h2>
        <p class="mb-4 lead">Stay informed about new property listings and exclusive offers.</p>
        <form class="row justify-content-center g-2">
            <div class="col-md-6 col-sm-8">
                <input type="email" class="form-control form-control-lg rounded-pill" placeholder="Enter your email" required>
            </div>
            <div class="col-auto">
                <button class="btn btn-light btn-lg rounded-pill px-4" type="submit">
                    Subscribe
                </button>
            </div>
        </form>
        <small class="d-block mt-3">We respect your privacy. No spam ever.</small>
    </div>
</section>

@endsection
