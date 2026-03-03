@extends('layouts.app')

@section('content')
<section id="testimonials" class="py-5 position-relative overflow-hidden"
        style="background: linear-gradient(120deg,#f8f9fa,#eef2f7);">

    <div class="container">
        <div class="text-center mb-5 animate-testimonial">
            <h2 class="fw-bold display-6 text-warning">What Our Customers Say</h2>
            <div class="mx-auto mb-4" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
            <p class="text-muted">Real feedback from our happy clients</p>
        </div>

        <div class="row g-4">

            <!-- Testimonial 1 -->
            <div class="col-md-4 animate-testimonial delay-1">
                <div class="card testimonial-card border-0 h-100 text-center p-4 shadow-lg">
                    <div class="testimonial-img mb-3">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg"
                             class="rounded-circle shadow-sm" width="80" height="80" alt="John Doe">
                    </div>
                    <div class="mb-3 text-warning fs-5">
                        ★★★★★
                    </div>
                    <p class="text-muted">
                        "Excellent booking experience, very smooth and fast!
                        The whole process was simple and hassle-free."
                    </p>
                    <h6 class="fw-bold mb-0">John Doe</h6>
                    <small class="text-muted">Satisfied Customer</small>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-md-4 animate-testimonial delay-2">
                <div class="card testimonial-card border-0 h-100 text-center p-4 shadow-lg">
                    <div class="testimonial-img mb-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg"
                             class="rounded-circle shadow-sm" width="80" height="80" alt="Jane Smith">
                    </div>
                    <div class="mb-3 text-warning fs-5">
                        ★★★★★
                    </div>
                    <p class="text-muted">
                        "Friendly staff and beautiful houses. Highly recommend.
                        Will definitely book again!"
                    </p>
                    <h6 class="fw-bold mb-0">Jane Smith</h6>
                    <small class="text-muted">Happy Client</small>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-md-4 animate-testimonial delay-3">
                <div class="card testimonial-card border-0 h-100 text-center p-4 shadow-lg">
                    <div class="testimonial-img mb-3">
                        <img src="https://randomuser.me/api/portraits/men/65.jpg"
                             class="rounded-circle shadow-sm" width="80" height="80" alt="Ali Khan">
                    </div>
                    <div class="mb-3 text-warning fs-5">
                        ★★★★★
                    </div>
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

<!-- Extra CSS -->
<style>
/* Card Styling */
.testimonial-card {
    border-radius: 20px;
    background: #ffffff;
    transition: all 0.4s ease;
}

/* Hover Effect */
.testimonial-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* Image Zoom on Hover */
.testimonial-card:hover img {
    transform: scale(1.1);
}

/* Testimonial Image */
.testimonial-img img {
    transition: 0.4s ease;
}

/* Fade + Slide Animation */
.animate-testimonial {
    opacity: 0;
    transform: translateY(40px);
    animation: fadeUpTestimonial 1s ease forwards;
}

.delay-1 { animation-delay: 0.2s; }
.delay-2 { animation-delay: 0.4s; }
.delay-3 { animation-delay: 0.6s; }

@keyframes fadeUpTestimonial {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection
