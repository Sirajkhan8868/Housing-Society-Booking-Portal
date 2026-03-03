@extends('layouts.app')

@section('content')

<section id="services" class="py-5 position-relative overflow-hidden"
        style="background: linear-gradient(120deg,#f8f9fa,#eef1f5);">

    <div class="container text-center">

        <h2 class="fw-bold mb-3 display-6 animate-service text-warning">Our Services</h2>
                <div class="mx-auto mb-4" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
        <p class="text-muted mb-5 animate-service delay-1">
            We provide complete real estate solutions designed for comfort and excellence.
        </p>

        <div class="row g-4">

            <!-- Service 1 -->
            <div class="col-md-4 animate-service delay-2">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-house-door fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Property Booking</h5>
                        <p class="text-muted">
                            Secure and fast digital booking system for your dream home.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-4 animate-service delay-3">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-tools fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Maintenance Services</h5>
                        <p class="text-muted">
                            Professional property maintenance to ensure long-term comfort.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-4 animate-service delay-4">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-shield-check fs-1"></i>
                        </div>
                        <h5 class="fw-bold">24/7 Security</h5>
                        <p class="text-muted">
                            Gated community with advanced security and surveillance systems.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-md-4 animate-service delay-2">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-tree fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Green Parks</h5>
                        <p class="text-muted">
                            Beautiful parks and open spaces for relaxation and recreation.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="col-md-4 animate-service delay-3">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-building fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Commercial Areas</h5>
                        <p class="text-muted">
                            Nearby commercial hubs for shopping and business needs.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="col-md-4 animate-service delay-4">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-people fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Community Events</h5>
                        <p class="text-muted">
                            Regular events and activities to build a strong neighborhood bond.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

<style>
    /* Card Styling */
    .service-card {
        border-radius: 20px;
        padding: 30px 20px;
        transition: all 0.4s ease;
        background: #ffffff;
    }

    /* Hover Effect */
    .service-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    /* Warning Yellow Icon Circle */
    .icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffc107, #ffb300);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        transition: all 0.4s ease;
    }

    /* Icon Hover Animation */
    .service-card:hover .icon-wrapper {
        transform: rotate(10deg) scale(1.1);
        box-shadow: 0 10px 25px rgba(255,193,7,0.5);
    }

    /* Fade + Slide Animation */
    .animate-service {
        opacity: 0;
        transform: translateY(40px);
        animation: fadeUpService 1s ease forwards;
    }

    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }
    .delay-4 { animation-delay: 0.8s; }

    @keyframes fadeUpService {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

</section>

@endsection
