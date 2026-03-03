@extends('layouts.app')

@section('content')
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">

            <!-- Sign Up Card -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow-lg rounded-4 p-4 signup-card">
                    <h3 class="text-center mb-4 fw-bold text-warning">Sign Up</h3>
                    <form>
                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-person-fill icon-input"></i>
                            <input type="text" class="form-control rounded-3 shadow-sm border-0 signup-input" placeholder="Full Name" required>
                        </div>

                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-envelope-fill icon-input"></i>
                            <input type="email" class="form-control rounded-3 shadow-sm border-0 signup-input" placeholder="Email" required>
                        </div>

                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-lock-fill icon-input"></i>
                            <input type="password" class="form-control rounded-3 shadow-sm border-0 signup-input" placeholder="Password" required>
                        </div>

                        <button type="submit" class="btn w-100 fw-bold py-3 rounded-pill signup-btn">Sign Up</button>
                    </form>

                    <p class="text-center mt-3 text-muted">Already have an account? <a href="{{ route('login') }}" class="text-warning">Login</a></p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Card Hover */
.signup-card {
    transition: all 0.4s ease;
}
.signup-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* Input with Icons */
.input-group-icon {
    position: relative;
}
.icon-input {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #ffc107;
    font-size: 1.2rem;
}

/* Inputs */
.signup-input {
    padding: 15px 15px 15px 45px;
    transition: all 0.3s ease;
}
.signup-input:focus,
.signup-input:hover {
    outline: none;
    box-shadow: 0 0 12px rgba(255,193,7,0.35);
    transform: translateY(-2px);
}

/* Button */
.signup-btn {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #fff;
    transition: all 0.3s ease;
}
.signup-btn:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 25px rgba(255,193,7,0.35);
}
</style>
@endsection
