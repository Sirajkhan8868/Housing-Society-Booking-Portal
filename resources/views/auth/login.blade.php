@extends('layouts.app')

@section('content')
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">

            <!-- Login Card -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow-lg rounded-4 p-4 login-card">
                    <h3 class="text-center mb-4 fw-bold text-warning">Login</h3>
                    <form>
                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-person-fill icon-input"></i>
                            <input type="text" class="form-control rounded-3 shadow-sm border-0 login-input" placeholder="Username" required>
                        </div>

                        <div class="mb-3 input-group-icon">
                            <i class="bi bi-lock-fill icon-input"></i>
                            <input type="password" class="form-control rounded-3 shadow-sm border-0 login-input" placeholder="Password" required>
                        </div>

                        <button type="submit" class="btn w-100 fw-bold py-3 rounded-pill login-btn">Login</button>
                    </form>

                    <p class="text-center mt-3 text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-warning">Sign Up</a></p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Card Hover */
.login-card {
    transition: all 0.4s ease;
}
.login-card:hover {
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
.login-input {
    padding: 15px 15px 15px 45px;
    transition: all 0.3s ease;
}
.login-input:focus,
.login-input:hover {
    outline: none;
    box-shadow: 0 0 12px rgba(255,193,7,0.35);
    transform: translateY(-2px);
}

/* Button */
.login-btn {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #fff;
    transition: all 0.3s ease;
}
.login-btn:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 25px rgba(255,193,7,0.35);
}
</style>
@endsection
