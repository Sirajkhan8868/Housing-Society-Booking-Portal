@extends('layouts.app')

@section('content')
<!-- Services Section -->
<section id="services" class="bg-light py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Our Services</h2>
        <p class="text-muted mb-5">We provide complete real estate solutions for your comfort.</p>

        <div class="row g-4">

            <!-- Service 1 -->
            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-house-door service-icon fs-1 text-primary mb-3"></i>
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
                        <i class="bi bi-tools service-icon fs-1 text-primary mb-3"></i>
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
                        <i class="bi bi-people service-icon fs-1 text-primary mb-3"></i>
                        <h5 class="fw-bold">Community Events</h5>
                        <p class="text-muted">
                            Organizing engaging events and activities to build a strong community.
                        </p>
                    </div>
                </div>
            </div>
             <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-people service-icon fs-1 text-primary mb-3"></i>
                        <h5 class="fw-bold">Community Events</h5>
                        <p class="text-muted">
                            Organizing engaging events and activities to build a strong community.
                        </p>
                    </div>
                </div>
            </div>
             <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-people service-icon fs-1 text-primary mb-3"></i>
                        <h5 class="fw-bold">Community Events</h5>
                        <p class="text-muted">
                            Organizing engaging events and activities to build a strong community.
                        </p>
                    </div>
                </div>
            </div>
             <div class="col-md-4">
                <div class="card service-card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <i class="bi bi-people service-icon fs-1 text-primary mb-3"></i>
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

<!-- Featured Properties CSS (page load only, no data) -->
<style>
/* Existing property-card CSS remains unchanged */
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
    background: #0d6efd;
    color: #fff;
    padding: 6px 15px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
}

.property-card .btn {
    border-radius: 30px;
    transition: 0.3s;
}

.property-card .btn:hover {
    transform: scale(1.05);
}

.service-icon {
    color: #0d6efd;
    transition: transform 0.3s ease, color 0.3s ease;
}

/* New: Services Card Hover Effect */
.service-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
}

.service-card:hover .service-icon {
    transform: scale(1.2);
    color: #0a58ca; /* slightly darker blue on hover */
}
</style>
@endsection
