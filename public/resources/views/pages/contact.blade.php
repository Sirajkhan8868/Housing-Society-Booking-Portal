@extends('layouts.app')

@section('content')

<section id="contact" class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card shadow-lg border-0 rounded-4 p-5" style="background: #ffffff;">
                    <h2 class="text-center mb-4 fw-bold" style="color: #0d6efd;">Contact Us</h2>
                    <p class="text-center text-muted mb-4">
                        Have a question or want to work with us? Send a message and we’ll get back to you shortly.
                    </p>

                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control rounded-3 shadow-sm border-0 contact-input"
                                   placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control rounded-3 shadow-sm border-0 contact-input"
                                   placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Message</label>
                            <textarea class="form-control rounded-3 shadow-sm border-0 contact-input" rows="5"
                                      placeholder="Write your message..." required></textarea>
                        </div>

                        <button type="submit" class="btn w-100 fw-bold py-3 rounded-pill contact-btn">
                            Send Message
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

<!-- Hover & Focus Styles -->
<style>
.contact-input {
    padding: 15px;
    transition: 0.3s ease;
}

.contact-input:focus,
.contact-input:hover {
    outline: none;
    box-shadow: 0 0 12px rgba(13, 110, 253, 0.35);
    transform: translateY(-2px);
}

.contact-btn {
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    color: #fff;
    transition: 0.3s ease;
}

.contact-btn:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 25px rgba(13, 110, 253, 0.35);
}
</style>

@endsection
