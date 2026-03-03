@extends('layouts.app')

@section('content')

<section id="listings" class="py-5" style="background: #f8f9fa;">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Featured Properties</h2>
        <p class="text-muted mb-5">Explore our handpicked premium properties.</p>

        <div class="row g-4">

            <!-- Property 1 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm position-relative overflow-hidden">
                    <div class="position-relative">
                        <span class="price-badge">$120,000</span>
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                             class="card-img-top property-img" alt="Luxury Apartment">
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Luxury Apartment</h5>
                        <p class="text-muted">2 Bed • 2 Bath • Spacious Living Area</p>
                        <a href="#" class="btn btn-primary w-100 property-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Property 2 -->
            <div class="col-md-4">
                <div class="card property-card shadow-sm position-relative overflow-hidden">
                    <div class="position-relative">
                        <span class="price-badge">$350,000</span>
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d"
                             class="card-img-top property-img" alt="Modern Villa">
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Modern Villa</h5>
                        <p class="text-muted">4 Bed • 3 Bath • Private Garden & Garage</p>
                        <a href="#" class="btn btn-primary w-100 property-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Property 3 -->
           <div class="col-md-4">
                <div class="card property-card shadow-sm position-relative overflow-hidden">
                    <div class="position-relative">
                        <span class="price-badge">$250,000</span>
                        <img src="https://images.unsplash.com/photo-1599423300746-b62533397364"
                             class="card-img-top property-img" alt="Family House">
                    </div>
                    <div class="card-body text-start">
                        <h5 class="fw-bold">Family House</h5>
                        <p class="text-muted">3 Bed • 2 Bath • Cozy & Modern</p>
                        <a href="#" class="btn btn-primary w-100 property-btn">Book Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Custom CSS for hover effects -->
<style>
.property-card {
    border-radius: 20px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.property-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.property-img {
    height: 250px;
    object-fit: cover;
    transition: transform 0.4s ease;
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
    transition: background 0.3s ease;
}

.property-card:hover .price-badge {
    background: #6610f2;
}

.property-btn {
    border-radius: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.property-btn:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 20px rgba(13,110,253,0.3);
}
</style>

@endsection
