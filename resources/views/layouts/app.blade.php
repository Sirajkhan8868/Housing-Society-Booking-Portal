<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'University Enclave')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
          integrity="sha512-pQJfD+WzJfA7g8oTcN9SmwTtP8H7xj5Caw3pCjKx1P3XihhlZH7RwR4t+G3dH42mKmOmv1OZdfcz+3lI+6xZcw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
          <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
     <style>
          .custom-navbar {
            background-color: #D4A017;
            padding: 15px 0;
            transition: 0.3s ease-in-out;
        }

        .navbar-brand {
            font-size: 22px;
            letter-spacing: 1px;
        }

        /* ===== NAV LINKS ===== */
        .custom-navbar .nav-link {
            position: relative;
            font-weight: 500;
            margin-left: 20px;
            transition: 0.3s ease-in-out;
            padding-bottom: 6px;
        }

        /* Only Underline Animation */
        .custom-navbar .nav-link::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 3px;
            background-color: white;
            left: 0;
            bottom: 0;
            transition: 0.4s ease-in-out;
            border-radius: 50px;
        }

        /* Hover Effect */
        .custom-navbar .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- Added 'custom-navbar' class so the scroll script works -->
   <nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            University Enclave
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link fs-5 {{ request()->routeIs('home') ? '' : '' }}"
                       href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 {{ request()->routeIs('about') ? 'active-link' : '' }}"
                       href="{{ route('about') }}">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 {{ request()->routeIs('services') ? 'active-link' : '' }}"
                       href="{{ route('services') }}">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 {{ request()->routeIs('testimonials') ? 'active-link' : '' }}"
                       href="{{ route('testimonials') }}">Testimonials</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-5 {{ request()->routeIs('contact') ? 'active-link' : '' }}"
                       href="{{ route('contact') }}">Contact</a>
                </li>

                @guest
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link fs-5" href="{{ route('login') }}">Login</a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="btn border border-white text-white px-4 fs-6 rounded-pill"
                         href="{{ route('register') }}">
                        Sign Up
                       </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                           href="#" role="button" data-bs-toggle="dropdown">
                            <span class="me-2">👤</span>
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>
    <!-- Page Content -->
    <main class="pt-5">
        @yield('content')
    </main>

    <!-- Footer -->
  <footer class="text-white pt-5 mt-5 position-relative overflow-hidden"
        style="background: linear-gradient(120deg, #141414, #2c2c2c, #1f1f1f);">

    <!-- Background Glow -->
    <div class="footer-glow"></div>

    <div class="container position-relative">
        <div class="row gy-4">

            <!-- About Section -->
            <div class="col-md-3 text-center text-md-start">
                <h5 class="fw-bold">University Enclave</h5>
                <p class="small">
                    Providing premium services and solutions for students and faculty.
                    Follow us on social media for updates!
                </p>
                <div class="d-flex justify-content-center justify-content-md-start mt-2">
                    <a href="#" class="text-white me-2 fs-5 social-hover"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-2 fs-5 social-hover"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-2 fs-5 social-hover"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white fs-5 social-hover"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 text-center">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="/" class="text-white text-decoration-none link-hover">Home</a></li>
                    <li><a href="/about" class="text-white text-decoration-none link-hover">About</a></li>
                    <li><a href="/services" class="text-white text-decoration-none link-hover">Services</a></li>
                    <li><a href="/contact" class="text-white text-decoration-none link-hover">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-md-3 text-center">
                <h5 class="fw-bold">Our Services</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none link-hover">Academic Advising</a></li>
                    <li><a href="#" class="text-white text-decoration-none link-hover">Campus Housing</a></li>
                    <li><a href="#" class="text-white text-decoration-none link-hover">Events & Workshops</a></li>
                    <li><a href="#" class="text-white text-decoration-none link-hover">Student Support</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-3 text-center text-md-end">
                <h5 class="fw-bold">Contact Us</h5>
                <p class="small mb-1"><i class="fas fa-map-marker-alt me-2"></i>123 University Road</p>
                <p class="small mb-1"><i class="fas fa-phone me-2"></i>+92 300 1234567</p>
                <p class="small mb-3"><i class="fas fa-envelope me-2"></i>info@universityenclave.com</p>
            </div>

        </div>

        <hr class="border-light mt-4">
        <p class="text-center mb-0 small">
            © {{ date('Y') }} University Enclave. All rights reserved.
        </p>
    </div>

    <style>
        /* Same Glow Background */
        .footer-glow {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,192,64,0.15) 0%, transparent 70%);
            animation: rotateGlowFooter 15s linear infinite;
            z-index: 0;
        }

        @keyframes rotateGlowFooter {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        footer .container {
            z-index: 2;
        }

        /* Hover Effects */
        .link-hover {
            transition: all 0.3s ease;
        }

        .link-hover:hover {
            color: #f0c040 !important;
            text-decoration: underline;
        }

        .social-hover {
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .social-hover:hover {
            color: #f0c040 !important;
            transform: scale(1.15);
        }
    </style>
</footer>

<a href="https://wa.me/923001234567" target="_blank" class="floating-btn whatsapp-btn">
    <i class="fab fa-whatsapp"></i>
</a>

<a href="tel:+923001234567" class="floating-btn call-btn">
    <i class="fas fa-phone-alt"></i>
</a>

<!-- Floating Buttons CSS -->
<style>
/* Floating Buttons */
.floating-btn {
    position: fixed;
    right: 20px;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.8rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    z-index: 9999;
}

.whatsapp-btn {
    bottom: 100px; /* position above call button */
    background-color: #25D366;
}

.call-btn {
    bottom: 30px;
    background-color: #FFC107;
}

/* Hover Effects */
.floating-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

/* Gentle float animation */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

.floating-btn {
    animation: float 3s ease-in-out infinite;
}
</style>

<!-- Font Awesome CDN for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


    @stack('scripts')
</body>
</html>
