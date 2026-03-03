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
    <footer class="bg-dark text-white pt-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 text-center text-md-start">
                    <h5>University Enclave Website</h5>
                    <p class="small">Providing awesome services and solutions. Follow us on social media!</p>
                </div>
                <div class="col-md-4 mb-3 text-center">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="/about" class="text-white text-decoration-none">About</a></li>
                        <li><a href="/contact" class="text-white text-decoration-none">Contact</a></li>
                        <li><a href="/services" class="text-white text-decoration-none">Services</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3 text-center text-md-end">
                    <h5>Follow Us</h5>
                    <a href="https://facebook.com" target="_blank" class="text-white me-2 fs-4"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" target="_blank" class="text-white me-2 fs-4"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank" class="text-white me-2 fs-4"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank" class="text-white fs-4"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <hr class="bg-white">
            <p class="text-center mb-0 small">© {{ date('Y') }} University Enclave. All rights reserved.</p>
        </div>
    </footer>

    <script>
        window.addEventListener("scroll", function() {
            let navbar = document.querySelector(".custom-navbar");
            if (navbar) {
                navbar.classList.toggle("scrolled", window.scrollY > 50);
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
