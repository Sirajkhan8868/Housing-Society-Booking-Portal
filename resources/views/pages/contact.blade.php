@extends('layouts.app')

@section('content')

<section id="contact" class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card shadow-lg border-0 rounded-4 p-5 bg-white contact-card">
                    <h2 class="text-center mb-4 fw-bold text-warning">Contact Us</h2>
                                <div class="mx-auto mb-4" style="width: 60px; height: 4px; background-color: #D4A017;"></div>
                    <p class="text-center text-muted mb-4">
                        Have a question or want to work with us? Send a message and we’ll get back to you shortly.
                    </p>

                    <form>
                        <!-- Full Name -->
                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-person-fill icon-input"></i>
                            <input type="text" class="form-control rounded-3 contact-input border-0 shadow-sm"
                                   placeholder="Full Name" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-envelope-fill icon-input"></i>
                            <input type="email" class="form-control rounded-3 contact-input border-0 shadow-sm"
                                   placeholder="Email Address" required>
                        </div>

                        <!-- Message -->
                        <div class="mb-3 input-group-icon">
                            <textarea class="form-control rounded-3 contact-input border-0 shadow-sm" rows="5"
                                      placeholder="Write your message..." required></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn w-100 fw-bold py-3 rounded-pill contact-btn">
                            Send Message
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

<!-- Form Styling -->
<style>
/* Card hover */
.contact-card {
    transition: all 0.4s ease;
}
.contact-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* Icon inside input */
.input-group-icon {
    position: relative;
}
.icon-input {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #ffc107; /* warning color */
    font-size: 1.2rem;
}

/* Inputs */
.contact-input {
    padding: 15px 15px 15px 45px;
    transition: all 0.3s ease;
}
.contact-input:focus,
.contact-input:hover {
    outline: none;
    box-shadow: 0 0 12px rgba(255,193,7,0.35); /* golden glow */
    transform: translateY(-2px);
}

/* Button */
.contact-btn {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #fff;
    transition: all 0.3s ease;
}
.contact-btn:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 25px rgba(255,193,7,0.35);
}
</style>

@endsection
