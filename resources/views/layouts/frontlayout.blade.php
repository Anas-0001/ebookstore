<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="gramentheme">
    <meta name="description" content="Bookle - Book Store">
    <title>@yield('title', 'Bookle - Book Store')</title>
    <link rel="shortcut icon" href="{{ asset('frontasset/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('frontasset/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="{{ asset('frontasset/js/jquery-3.7.1.min.js') }}"></script>
</head>

<body>
    <!-- Cursor follower -->
    <div class="cursor-follower"></div>

    <!-- Preloader -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner"></div>
            <div class="txt-loading">
                <span data-text-preloader="B" class="letters-loading">B</span>
                <span data-text-preloader="O" class="letters-loading">O</span>
                <span data-text-preloader="O" class="letters-loading">O</span>
                <span data-text-preloader="K" class="letters-loading">K</span>
                <span data-text-preloader="L" class="letters-loading">L</span>
                <span data-text-preloader="E" class="letters-loading">E</span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back To Top -->
    <button id="back-top" class="back-to-top">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    <!-- Offcanvas Area -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('frontasset/img/logo/black-logo.svg') }}" alt="logo-img">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Contact Info</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon"><i class="fal fa-map-marker-alt"></i></div>
                                <div class="offcanvas__contact-text"><a href="#">Main Street, Melbourne, Australia</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15"><i class="fal fa-envelope"></i></div>
                                <div class="offcanvas__contact-text"><a
                                        href="mailto:info@example.com">info@example.com</a></div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15"><i class="fal fa-clock"></i></div>
                                <div class="offcanvas__contact-text"><a href="#">Mon-Friday, 09am -05pm</a></div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15"><i class="far fa-phone"></i></div>
                                <div class="offcanvas__contact-text"><a href="tel:+11002345909">+923343613962</a></div>
                            </li>
                        </ul>
                        <div class="social-icon d-flex align-items-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Top -->
    <div class="header-top-1">
        <div class="container">
            <div class="header-top-wrapper">
                <ul class="contact-list">
                    <li><i class="fa-regular fa-phone"></i><a href="tel:+20866660112">+923343613962</a></li>
                    <li><i class="far fa-envelope"></i><a href="mailto:info@example.com">info@example.com</a></li>
                    <li><i class="far fa-clock"></i><span>Sunday - Fri: 9 aM - 6 pM</span></li>
                </ul>
                <ul class="list">
                    <li><i class="fa-light fa-comments"></i><a href="#">Live Chat</a></li>
                    <li><i class="fa-light fa-user"></i>
                        @auth
                        <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit"
                                style="background:none; border:none; color:#fff; cursor:pointer; padding:0;">
                                | Logout
                            </button>
                        </form>
                        | <a href="{{ route('my.orders') }}">My Orders</a>
                        @else
                        <a href="{{ route('login') }}">Login</a> |
                        <a href="{{ route('register') }}">Register</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sticky Header -->
    <header class="header-1 sticky-header">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-6 col-md-6 col-lg-10 col-xl-8 col-xxl-10">
                            <div class="header-left">
                                <div class="logo">
                                    <a href="{{ url('/') }}" class="header-logo">
                                        <img src="{{ asset('frontasset/img/logo/white-logo.svg') }}" alt="logo-img">
                                    </a>
                                </div>
                                <div class="mean__menu-wrapper">
                                    <div class="main-menu">
                                        <nav id="mobile-menu">
                                            <ul>
                                                <li>
                                                    <a href="{{ url('/') }}">Home <i class="fas fa-angle-down"></i></a>
                                                    <ul class="submenu">
                                                        <li><a href="{{ url('/') }}">Home 01</a></li>
                                                        <li><a href="{{ url('/home2') }}">Home 02</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/shop') }}">Shop <i
                                                            class="fas fa-angle-down"></i></a>
                                                    <ul class="submenu">
                                                        <li><a href="{{ url('/shop') }}">Shop Default</a></li>
                                                        <li><a href="{{ route('cart.index') }}">Shop Cart</a></li>
                                                        <li><a href="{{ route('checkout.index') }}">Checkout</a></li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="#">Pages <i class="fas fa-angle-down"></i></a>
                                                    <ul class="submenu">
                                                        <li><a href="{{ route('about') }}">About Us</a></li>
                                                        <li><a href="{{ route('author') }}">About The Creator</a></li>
                                                        <li><a href="{{ route('faq') }}">FAQ's</a></li>
                                                        <li><a href="{{ route('competitions.index') }}">Competitions</a>
                                                        </li>
                                                        <li><a href="{{ route('my.orders') }}">My Orders</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6 col-lg-2 col-xl-4 col-xxl-2">
                            <div class="header-right d-flex align-items-center justify-content-end gap-3">

                                {{-- Cart Icon - sirf logged in user ko dikhao --}}
                                @auth
                                @php $cartCount = count(session()->get('cart', [])); @endphp

                                <a href="{{ route('cart.index') }}"
                                    style="position:relative; width:45px; height:45px; border-radius:50%; border:1px solid #333; display:flex; align-items:center; justify-content:center; color:#333; font-size:18px; text-decoration:none;">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#333"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3H.5a.5.5 0 0 1-.5-.5zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z" />
                                    </svg>

                                    <span
                                        style="position:absolute; top:-6px; right:-6px; background:#e74c3c; color:#fff; border-radius:50%; width:20px; height:20px; font-size:11px; font-weight:600; display:flex; align-items:center; justify-content:center;">
                                        {{ $cartCount }}
                                    </span>

                                </a>

                                @endauth

                                {{-- Hamburger --}}
                                <div class="header-humbager">
                                    <a class="sidebar__toggle" href="javascript:void(0)">
                                        <div class="bar-icon-2">
                                            <img src="{{ asset('frontasset/img/icon/icon-13.svg') }}" alt="img">
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    @yield('frontcontent')

    <!-- Footer -->
    <footer class="footer-section footer-bg">
        <div class="container">
            <div class="contact-info-area">
                <div class="contact-info-items wow fadeInUp" data-wow-delay=".2s">
                    <div class="icon"><i class="icon-icon-5"></i></div>
                    <div class="content">
                        <p>Call Us 7/24</p>
                        <h3><a href="tel:+2085550112">+208-555-0112</a></h3>
                    </div>
                </div>
                <div class="contact-info-items wow fadeInUp" data-wow-delay=".4s">
                    <div class="icon"><i class="icon-icon-6"></i></div>
                    <div class="content">
                        <p>Make a Quote</p>
                        <h3><a href="mailto:example@gmail.com">example@gmail.com</a></h3>
                    </div>
                </div>
                <div class="contact-info-items wow fadeInUp" data-wow-delay=".6s">
                    <div class="icon"><i class="icon-icon-7"></i></div>
                    <div class="content">
                        <p>Opening Hour</p>
                        <h3>Sunday - Fri: 9 aM - 6 pM</h3>
                    </div>
                </div>
                <div class="contact-info-items wow fadeInUp" data-wow-delay=".8s">
                    <div class="icon"><i class="icon-icon-8"></i></div>
                    <div class="content">
                        <p>Location</p>
                        <h3>4517 Washington ave.</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-widgets-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <a href="{{ url('/') }}"><img src="{{ asset('frontasset/img/logo/white-logo.svg') }}"
                                        alt="logo-img"></a>
                            </div>
                            <div class="footer-content">
                                <p>Phasellus ultricies aliquam volutpat ullamcorper laoreet neque, a lacinia curabitur
                                    lacinia mollis</p>
                                <div class="social-icon d-flex align-items-center">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 ps-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Customer Support</h3>
                            </div>
                            <ul class="list-area">
                                <li><a href="#"><i class="fa-solid fa-chevrons-right"></i> Store List</a></li>
                                <li><a href="#"><i class="fa-solid fa-chevrons-right"></i> Opening Hours</a></li>
                                <li><a href="#"><i class="fa-solid fa-chevrons-right"></i> Contact Us</a></li>
                                <li><a href="#"><i class="fa-solid fa-chevrons-right"></i> Return Policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 ps-lg-5 wow fadeInUp" data-wow-delay=".6s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Categories</h3>
                            </div>
                            <ul class="list-area">
                                @foreach(\App\Models\Category::where('is_active', 1)->take(4)->get() as $cat)
                                <li><a href="#"><i class="fa-solid fa-chevrons-right"></i> {{ $cat->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Newsletter</h3>
                            </div>
                            <div class="footer-content">
                                <p>Sign up to weekly newsletter to get the latest updates.</p>
                                <div class="footer-input">
                                    <input type="email" placeholder="Enter Email Address">
                                    <button class="newsletter-btn" type="submit">
                                        <i class="fa-regular fa-paper-plane"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-wrapper d-flex align-items-center justify-content-between">
                    <p>© All Copyright 2024 by <a href="{{ url('/') }}">Bookle</a></p>
                    <ul class="brand-logo">
                        <li><a href="#"><img src="{{ asset('frontasset/img/visa-logo.png') }}" alt="img"></a></li>
                        <li><a href="#"><img src="{{ asset('frontasset/img/mastercard.png') }}" alt="img"></a></li>
                        <li><a href="#"><img src="{{ asset('frontasset/img/payoneer.png') }}" alt="img"></a></li>
                        <li><a href="#"><img src="{{ asset('frontasset/img/affirm.png') }}" alt="img"></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>


    <script src="{{ asset('frontasset/js/viewport.jquery.js') }}"></script>
    <script src="{{ asset('frontasset/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/jquery.waypoints.js') }}"></script>
    <script src="{{ asset('frontasset/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/gsap.min.js') }}"></script>
    <script src="{{ asset('frontasset/js/main.js') }}"></script>
</body>

</html>