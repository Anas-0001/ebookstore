@extends('layouts.frontlayout')
@section('title', 'Home - Bookle')
@section('frontcontent')

    <!-- Hero Section -->
    <div class="hero-section hero-1 fix">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-8 col-lg-6">
                    <div class="hero-items">
                        <div class="book-shape">
                            <img src="{{ asset('frontasset/img/hero/book.png') }}" alt="shape-img">
                        </div>
                        <div class="frame-shape1 float-bob-x">
                            <img src="{{ asset('frontasset/img/hero/frame.png') }}" alt="shape-img">
                        </div>
                        <div class="frame-shape2 float-bob-y">
                            <img src="{{ asset('frontasset/img/hero/frame-2.png') }}" alt="shape-img">
                        </div>
                        <div class="frame-shape3">
                            <img src="{{ asset('frontasset/img/hero/xstar.png') }}" alt="img">
                        </div>
                        <div class="frame-shape4 float-bob-x">
                            <img src="{{ asset('frontasset/img/hero/frame-shape.png') }}" alt="img">
                        </div>
                        <div class="bg-shape1">
                            <img src="{{ asset('frontasset/img/hero/bg-shape.png') }}" alt="img">
                        </div>
                        <div class="bg-shape2">
                            <img src="{{ asset('frontasset/img/hero/bg-shape2.png') }}" alt="shape-img">
                        </div>
                        <div class="hero-content">
                            <h6 class="wow fadeInUp" data-wow-delay=".3s">Up to 30% Off</h6>
                            <h1 class="wow fadeInUp" data-wow-delay=".5s">Get Your New Book <br> With The Best Price</h1>
                            <div class="form-clt wow fadeInUp" data-wow-delay=".9s">
                                <button type="submit" class="theme-btn">
                                    Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-4 col-lg-6">
                    <div class="girl-image">
                        <img class="float-bob-x" src="{{ asset('frontasset/img/hero/hero-girl.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Section -->
    <section class="feature-section fix section-padding">
        <div class="container">
            <div class="feature-wrapper">
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".2s">
                    <div class="icon"><i class="icon-icon-1"></i></div>
                    <div class="content"><h3>Return & refund</h3><p>Money back guarantee</p></div>
                </div>
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".4s">
                    <div class="icon"><i class="icon-icon-2"></i></div>
                    <div class="content"><h3>Secure Payment</h3><p>30% off by subscribing</p></div>
                </div>
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".6s">
                    <div class="icon"><i class="icon-icon-3"></i></div>
                    <div class="content"><h3>Quality Support</h3><p>Always online 24/7</p></div>
                </div>
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".8s">
                    <div class="icon"><i class="icon-icon-4"></i></div>
                    <div class="content"><h3>Daily Offers</h3><p>20% off by subscribing</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books Section -->
    <section class="shop-section section-padding fix pt-0">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Featured Books</h2>
                </div>
                <a href="#" class="theme-btn transparent-btn wow fadeInUp" data-wow-delay=".5s">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
            </div>
            <div class="swiper book-slider">
                <div class="swiper-wrapper">
                    @foreach($books as $book)
                    <div class="swiper-slide">
                        <div class="shop-box-items style-2">
                            <div class="book-thumb center">
                                @if($book->cover_image)
                                    <a href="{{ route('book.detail', $book->id) }}">
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="img" style="height: 200px; object-fit: cover;">
                                    </a>
                                @else
                                    <a href="{{ route('book.detail', $book->id) }}">
                                        <img src="{{ asset('frontasset/img/book/01.png') }}" alt="img">
                                    </a>
                                @endif
                            </div>
                            <div class="shop-content">
                                <h5>{{ $book->category->name ?? 'General' }}</h5>
                                <h3><a href="{{ route('book.detail', $book->id) }}">{{ $book->title }}</a></h3>
                                <ul class="price-list">
                                    <li>${{ $book->price }}</li>
                                </ul>
                                <ul class="author-post">
                                    <li class="authot-list">
                                        <span class="content">{{ $book->author }}</span>
                                    </li>
                                </ul>
                            </div>
                              <div class="shop-button">
                            @auth
                                <a href="{{ route('book.detail', $book->id) }}" class="theme-btn">
                                    <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                                </a>
                            @else
                                <a href="{{ route('book.detail', $book->id) }}" class="theme-btn">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                            @endauth
                        </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Book Categories Section -->
    <section class="book-catagories-section fix section-padding">
        <div class="container">
            <div class="book-catagories-wrapper">
                <div class="section-title text-center">
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Top Categories Book</h2>
                </div>
                <div class="array-button">
                    <button class="array-prev"><i class="fal fa-arrow-left"></i></button>
                    <button class="array-next"><i class="fal fa-arrow-right"></i></button>
                </div>
                <div class="swiper book-catagories-slider">
                    <div class="swiper-wrapper">
                        @foreach($categories as $index => $category)
                        <div class="swiper-slide">
                            <div class="book-catagories-items">
                                <div class="book-thumb">
                                    @if($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}" alt="img" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%;">
                                    @else
                                        <img src="{{ asset('frontasset/img/book-categori/01.png') }}" alt="img">
                                    @endif
                                    <div class="circle-shape">
                                        <img src="{{ asset('frontasset/img/book-categori/circle-shape.png') }}" alt="shape-img">
                                    </div>
                                </div>
                                <div class="number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                                <h3>
                                    <a href="#">
                                        {{ $category->name }} ({{ $category->books->count() }})
                                    </a>
                                </h3>
                            </div>
                        </div>
                        @endforeach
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
                    <h2 class="mb-40 wow fadeInUp" data-wow-delay=".3s">Get 25% discount in all <br> kind of super Selling</h2>
                    <a href="#" class="theme-btn wow fadeInUp" data-wow-delay=".5s">Shop Now <i class="fa-solid fa-arrow-right-long"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section fix section-padding pt-0">
        <div class="container">
            <div class="section-title text-left">
                <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">What our client say</h2>
            </div>
            <div class="swiper testimonial-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>One of the most powerful takeaways from this book is the emphasis on adopting a mindset of abundance and possibility.</p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info">
                                    <div class="client-img bg-cover" style="background-image: url('{{ asset('frontasset/img/testimonial/01.jpg') }}');">
                                        <div class="icon"><img class="shape" src="{{ asset('frontasset/img/testimonial/shape.svg') }}" alt="img"></div>
                                    </div>
                                    <div class="content">
                                        <h3>Ronald Richards</h3>
                                        <span>Marketing Coordinator</span>
                                    </div>
                                </div>
                                <div class="logo"><img src="{{ asset('frontasset/img/testimonial/logo1.png') }}" alt=""></div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>The book encourages readers to step out of their comfort zones and embrace a more positive outlook on life.</p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info">
                                    <div class="client-img bg-cover" style="background-image: url('{{ asset('frontasset/img/testimonial/02.jpg') }}');">
                                        <div class="icon"><img class="shape" src="{{ asset('frontasset/img/testimonial/shape.svg') }}" alt="img"></div>
                                    </div>
                                    <div class="content">
                                        <h3>Dianne Russell</h3>
                                        <span>Project Manager</span>
                                    </div>
                                </div>
                                <div class="logo"><img src="{{ asset('frontasset/img/testimonial/logo2.png') }}" alt=""></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection