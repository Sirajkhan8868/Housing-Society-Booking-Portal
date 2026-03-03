@extends('layouts.app')

@section('content')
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
                    <div class="mb-3">
                        ⭐⭐⭐⭐⭐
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
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">
                        ⭐⭐⭐⭐⭐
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
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">
                        ⭐⭐⭐⭐⭐
                    </div>
                    <p class="text-muted">
                        "Booking my apartment was so easy online.
                        Great service and quick response!"
                    </p>
                    <h6 class="fw-bold mb-0">Ali Khan</h6>
                    <small class="text-muted">Verified User</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">
                        ⭐⭐⭐⭐⭐
                    </div>
                    <p class="text-muted">
                        "Booking my apartment was so easy online.
                        Great service and quick response!"
                    </p>
                    <h6 class="fw-bold mb-0">Ali Khan</h6>
                    <small class="text-muted">Verified User</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">
                        ⭐⭐⭐⭐⭐
                    </div>
                    <p class="text-muted">
                        "Booking my apartment was so easy online.
                        Great service and quick response!"
                    </p>
                    <h6 class="fw-bold mb-0">Ali Khan</h6>
                    <small class="text-muted">Verified User</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-lg h-100 text-center p-4 testimonial-card">
                    <div class="mb-3">
                        ⭐⭐⭐⭐⭐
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
.testimonial-card {
    border-radius: 15px;
    transition: all 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}
</style>
@endsection
