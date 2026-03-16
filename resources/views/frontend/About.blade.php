@extends('layouts.frontlayout')
@section('title', 'About Us - Bookle')
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>About Us</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>About Us</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<section class="about-section fix section-padding">
    <div class="container">
        <div class="about-wrapper">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="about-image">
                        <img src="{{ asset('frontasset/img/about.jpg') }}" alt="img">
                        <div class="video-box">
                            <a href="https://www.youtube.com/watch?v=Cn4G2lZ_g2I" class="video-btn ripple video-popup">
                                <i class="fa-solid fa-play"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="section-title">
                            <h2 class="wow fadeInUp" data-wow-delay=".3s">About the Bookle <br> Books Store</h2>
                        </div>
                        <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            We are a leading online book publishing portal dedicated to connecting readers with the best books across all genres. Our platform offers comics, novels, story books, general knowledge books, quiz books, journals and much more.
                        </p>
                        <p class="mt-3 wow fadeInUp" data-wow-delay=".7s">
                            Our mission is to make knowledge accessible to everyone. Registered users can purchase books in PDF format for instant download, or order hard copies and CDs delivered straight to their doorstep. We also host exciting writing competitions to encourage talented writers worldwide.
                        </p>
                        <a href="{{ route('contact') }}" class="link-btn wow fadeInUp" data-wow-delay=".8s">
                            Contact Us <i class="fa-regular fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner Section -->
<section class="cta-banner-section fix section-padding pt-0">
    <div class="container">
        <div class="cta-banner-wrapper section-padding bg-cover"
            style="background-image: url('{{ asset('frontasset/img/cta-banner.jpg') }}');">
            <div class="book-shape">
                <img src="{{ asset('frontasset/img/book-shape.png') }}" alt="shape-img">
            </div>
            <div class="girl-shape float-bob-x">
                <img src="{{ asset('frontasset/img/girl-shape-2.png') }}" alt="shape-img">
            </div>
            <div class="cta-content text-center">
                <h2 class="text-white mb-40 wow fadeInUp" data-wow-delay=".3s">Get 25% discount in all <br> kind of super Selling</h2>
                <a href="{{ url('/shop') }}" class="theme-btn white-bg wow fadeInUp" data-wow-delay=".5s">
                    Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="testimonial-section fix section-padding pt-0">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">Customer Feedback</h2>
            <p class="wow fadeInUp" data-wow-delay=".5s">What our readers say about us</p>
        </div>
        <div class="swiper testimonial-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-card-items">
                        <p>One of the most powerful takeaways from this book is the emphasis on adopting a mindset of abundance and possibility. The idea that we can choose to see opportunities rather than limitations is a game-changer.</p>
                        <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                            <div class="client-info">
                                <div class="client-img bg-cover" style="background-image: url('{{ asset('frontasset/img/testimonial/01.jpg') }}');">
                                    <div class="icon"><img class="shape" src="{{ asset('frontasset/img/testimonial/shape.svg') }}" alt="img"></div>
                                </div>
                                <div class="content">
                                    <h3>Ronald Richards</h3>
                                    <span>Marketing Coordinator</span>
                                    <div class="star">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                                        <i class="fa-regular fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="logo"><img src="{{ asset('frontasset/img/testimonial/logo1.png') }}" alt=""></div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card-items">
                        <p>The idea that we can choose to see opportunities rather than limitations is a game-changer. The book encourages readers to step out of their comfort zones and embrace a more positive outlook on life.</p>
                        <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                            <div class="client-info">
                                <div class="client-img bg-cover" style="background-image: url('{{ asset('frontasset/img/testimonial/02.jpg') }}');">
                                    <div class="icon"><img class="shape" src="{{ asset('frontasset/img/testimonial/shape.svg') }}" alt="img"></div>
                                </div>
                                <div class="content">
                                    <h3>Dianne Russell</h3>
                                    <span>Project Manager</span>
                                    <div class="star">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                                        <i class="fa-regular fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="logo"><img src="{{ asset('frontasset/img/testimonial/logo2.png') }}" alt=""></div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card-items">
                        <p>A transformative read that challenges conventional thinking and opens up new possibilities. As a reader, I found myself profoundly inspired by the stories and practical insights shared throughout.</p>
                        <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                            <div class="client-info">
                                <div class="client-img bg-cover" style="background-image: url('{{ asset('frontasset/img/testimonial/03.jpg') }}');">
                                    <div class="icon"><img class="shape" src="{{ asset('frontasset/img/testimonial/shape.svg') }}" alt="img"></div>
                                </div>
                                <div class="content">
                                    <h3>James Wilson</h3>
                                    <span>Software Engineer</span>
                                    <div class="star">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        <i class="fa-regular fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="logo"><img src="{{ asset('frontasset/img/testimonial/logo1.png') }}" alt=""></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team / Authors Section -->
<section class="team-section fix section-padding pt-0 margin-bottom-30">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">Featured Authors</h2>
            <p class="wow fadeInUp" data-wow-delay=".5s">Meet our talented published authors</p>
        </div>
        <div class="array-button">
            <button class="array-prev"><i class="fal fa-arrow-left"></i></button>
            <button class="array-next"><i class="fal fa-arrow-right"></i></button>
        </div>
        <div class="swiper team-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb"><img src="{{ asset('frontasset/img/team/01.jpg') }}" alt="img"></div>
                            <div class="shape-img"><img src="{{ asset('frontasset/img/team/shape-img.png') }}" alt="img"></div>
                        </div>
                        <div class="team-content text-center">
                            <h6>Esther Howard</h6>
                            <p>10 Published Books</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb"><img src="{{ asset('frontasset/img/team/02.jpg') }}" alt="img"></div>
                            <div class="shape-img"><img src="{{ asset('frontasset/img/team/shape-img.png') }}" alt="img"></div>
                        </div>
                        <div class="team-content text-center">
                            <h6>Shikhon Islam</h6>
                            <p>07 Published Books</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb"><img src="{{ asset('frontasset/img/team/03.jpg') }}" alt="img"></div>
                            <div class="shape-img"><img src="{{ asset('frontasset/img/team/shape-img.png') }}" alt="img"></div>
                        </div>
                        <div class="team-content text-center">
                            <h6>Kawser Ahmed</h6>
                            <p>04 Published Books</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb"><img src="{{ asset('frontasset/img/team/04.jpg') }}" alt="img"></div>
                            <div class="shape-img"><img src="{{ asset('frontasset/img/team/shape-img.png') }}" alt="img"></div>
                        </div>
                        <div class="team-content text-center">
                            <h6>Brooklyn Simmons</h6>
                            <p>15 Published Books</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb"><img src="{{ asset('frontasset/img/team/05.jpg') }}" alt="img"></div>
                            <div class="shape-img"><img src="{{ asset('frontasset/img/team/shape-img.png') }}" alt="img"></div>
                        </div>
                        <div class="team-content text-center">
                            <h6>Leslie Alexander</h6>
                            <p>05 Published Books</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb"><img src="{{ asset('frontasset/img/team/06.jpg') }}" alt="img"></div>
                            <div class="shape-img"><img src="{{ asset('frontasset/img/team/shape-img.png') }}" alt="img"></div>
                        </div>
                        <div class="team-content text-center">
                            <h6>Guy Hawkins</h6>
                            <p>12 Published Books</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection