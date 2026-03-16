@extends('layouts.frontlayout')
@section('title', 'Bookle - Online E-Book Store')
@section('frontcontent')

<!-- Hero Section -->
<div class="hero-section hero-2 fix">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-6 col-lg-6">
                <div class="hero-items">
                    <div class="frame-shape1 float-bob-x">
                        <img src="{{ asset('frontasset/img/hero/hero2-shape1.png') }}" alt="shape-img">
                    </div>
                    <div class="frame-shape2 float-bob-y">
                        <img src="{{ asset('frontasset/img/hero/hero2-shape2.png') }}" alt="shape-img">
                    </div>
                    <div class="book-image">
                        <img src="{{ asset('frontasset/img/hero/hero-book.png') }}" alt="img">
                    </div>
                    <div class="hero-content">
                        <h6 class="wow fadeInUp" data-wow-delay=".3s">Explore the books</h6>
                        <h1 class="wow fadeInUp" data-wow-delay=".5s">Expand Your Mind <br> Reading a Book</h1>
                        <p>Discover thousands of books in PDF, Hard Copy and CD format. Buy, read, and grow your knowledge from anywhere.</p>
                        <div class="form-clt wow fadeInUp mt-5" data-wow-delay=".9s">
                            <a href="{{ url('/shop') }}" class="theme-btn">
                                Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Book Banner Section -->
<section class="book-banner-section fix section-padding">
    <div class="container">
        <div class="row g-4">
            @foreach($categories->take(3) as $index => $category)
            @php
                $delays = ['.3s', '.5s', '.7s'];
                $bgImages = ['book-banner-1.jpg', 'book-banner-2.jpg', 'book-banner-3.jpg'];
                $bookImgs = ['book-1.png', 'book-2.png', 'book-3.png'];
            @endphp
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="{{ $delays[$index] }}">
                <div class="banner-book-card-items bg-cover"
                    style="background-image: url('{{ asset('frontasset/img/banner/' . $bgImages[$index]) }}');">
                    <div class="book-shape">
                        <img src="{{ asset('frontasset/img/banner/' . $bookImgs[$index]) }}" alt="img">
                    </div>
                    <div class="banner-book-content">
                        <h2>{{ $category->name }}</h2>
                        <h6>{{ $category->books->count() }} Books Available</h6>
                        <a href="{{ url('/shop?category=' . $category->id) }}" class="theme-btn white-bg">
                            Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Top Category Books -->
<section class="shop-section section-padding fix pt-0">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title">
                <h2 class="wow fadeInUp" data-wow-delay=".3s">Top Category Books</h2>
            </div>
            <a href="{{ url('/shop') }}" class="theme-btn transparent-btn wow fadeInUp" data-wow-delay=".5s">
                Explore More <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
        <div class="swiper book-slider">
            <div class="swiper-wrapper">
                @foreach($books->take(8) as $book)
                <div class="swiper-slide">
                    <div class="shop-box-items style-2">
                        <div class="book-thumb center">
                            <a href="{{ route('book.detail', $book->id) }}">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="height:220px; object-fit:cover;">
                                @else
                                    <img src="{{ asset('frontasset/img/book/01.png') }}" alt="{{ $book->title }}">
                                @endif
                            </a>
                            <ul class="shop-icon d-grid justify-content-center align-items-center">
                                <li><a href="{{ route('book.detail', $book->id) }}"><i class="far fa-eye"></i></a></li>
                            </ul>
                            <div class="shop-button">
                                @auth
                                <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="theme-btn">
                                        <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="theme-btn">
                                    <i class="fa-solid fa-lock"></i> Login to Buy
                                </a>
                                @endauth
                            </div>
                        </div>
                        <div class="shop-content">
                            <h5>{{ $book->category->name ?? 'Book' }}</h5>
                            <h3><a href="{{ route('book.detail', $book->id) }}">{{ Str::limit($book->title, 30) }}</a></h3>
                            <ul class="price-list">
                                <li>${{ number_format($book->price, 2) }}</li>
                            </ul>
                            <ul class="author-post">
                                <li class="authot-list">
                                    <span class="content">{{ $book->author ?? 'Unknown' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Competition Banner Section -->
@php
    $activeCompetition = \App\Models\Competition::where('status', 'active')
                            ->where('end_date', '>=', now())
                            ->latest()->first();
@endphp
@if($activeCompetition)
<section class="cta-banner-section fix section-padding pt-0">
    <div class="container">
        <div class="cta-banner-wrapper style-2 section-padding bg-cover"
            style="background-image: url('{{ asset('frontasset/img/cta-banner2.jpg') }}'); position:relative;">
            <div class="overlay"></div>
            <div class="cta-content text-left" style="position:relative; z-index:2;">
                <span style="background:#f39c12; color:#fff; padding:6px 16px; border-radius:20px; font-size:13px; font-weight:600; display:inline-block; margin-bottom:15px;">
                    🏆 Live Competition
                </span>
                <h2 class="text-white mb-3 wow fadeInUp" data-wow-delay=".3s">
                    {{ $activeCompetition->title }}
                </h2>
                <p class="text-white mb-4 wow fadeInUp" data-wow-delay=".4s" style="opacity:0.9; max-width:500px;">
                    {{ Str::limit($activeCompetition->description, 120) }}
                    @if($activeCompetition->prize)
                        <br><strong>🎁 Prize: {{ $activeCompetition->prize }}</strong>
                    @endif
                </p>
                <div class="d-flex gap-3 flex-wrap wow fadeInUp" data-wow-delay=".5s">
                    <a href="{{ route('competitions.show', $activeCompetition->id) }}" class="theme-btn white-bg">
                        Participate Now <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                    <a href="{{ route('competitions.index') }}" class="theme-btn" style="background:transparent; border:2px solid #fff; color:#fff;">
                        View All Competitions
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Featured Books -->
<section class="featured-books-section pt-100 pb-145 fix section-bg">
    <div class="container">
        <div class="section-title-area justify-content-center">
            <div class="section-title wow fadeInUp" data-wow-delay=".3s">
                <h2>Featured Books</h2>
            </div>
        </div>
        <div class="swiper featured-books-slider">
            <div class="swiper-wrapper">
                @foreach($books->shuffle()->take(6) as $book)
                <div class="swiper-slide">
                    <div class="shop-box-items style-4 wow fadeInUp" data-wow-delay=".2s">
                        <div class="book-thumb center">
                            <a href="{{ route('book.detail', $book->id) }}">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="height:200px; object-fit:cover;">
                                @else
                                    <img src="{{ asset('frontasset/img/book/07.png') }}" alt="{{ $book->title }}">
                                @endif
                            </a>
                        </div>
                        <div class="shop-content">
                            <ul class="book-category">
                                <li class="book-category-badge">{{ $book->category->name ?? 'General' }}</li>
                            </ul>
                            <h3><a href="{{ route('book.detail', $book->id) }}">{{ Str::limit($book->title, 30) }}</a></h3>
                            <ul class="author-post">
                                <li class="authot-list">
                                    <span class="content">{{ $book->author ?? 'Unknown' }}</span>
                                </li>
                            </ul>
                            <div class="book-availablity">
                                <div class="details">
                                    <ul class="price-list">
                                        <li>${{ number_format($book->price, 2) }}</li>
                                    </ul>
                                    <span style="font-size:12px; color:@if($book->format == 'PDF') #27ae60 @elseif($book->format == 'Hard Copy') #3498db @else #e67e22 @endif; font-weight:600;">
                                        {{ $book->format }}
                                    </span>
                                </div>
                                <div class="shop-btn">
                                    @auth
                                    <form action="{{ route('cart.add', $book->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background:none; border:none; cursor:pointer;">
                                            <i class="fa-regular fa-basket-shopping"></i>
                                        </button>
                                    </form>
                                    @else
                                    <a href="{{ route('login') }}"><i class="fa-regular fa-basket-shopping"></i></a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="best-seller-section section-padding fix">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title wow fadeInUp" data-wow-delay=".3s">
                <h2>Best Sellers</h2>
            </div>
            <a href="{{ url('/shop') }}" class="theme-btn transparent-btn wow fadeInUp" data-wow-delay=".5s">
                Explore More <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
        <div class="book-shop-wrapper style-2">
            @foreach($books->sortByDesc('price')->take(3) as $book)
            <div class="shop-box-items style-3 wow fadeInUp" data-wow-delay=".2s">
                <div class="book-thumb center">
                    <a href="{{ route('book.detail', $book->id) }}">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="height:180px; object-fit:cover;">
                        @else
                            <img src="{{ asset('frontasset/img/book/07.png') }}" alt="{{ $book->title }}">
                        @endif
                    </a>
                </div>
                <div class="shop-content">
                    <ul class="book-category">
                        <li class="book-category-badge">{{ $book->category->name ?? 'General' }}</li>
                    </ul>
                    <h3><a href="{{ route('book.detail', $book->id) }}">{{ Str::limit($book->title, 30) }}</a></h3>
                    <ul class="author-post">
                        <li class="authot-list">
                            <span class="content">{{ $book->author ?? 'Unknown' }}</span>
                        </li>
                    </ul>
                    <ul class="price-list">
                        <li>${{ number_format($book->price, 2) }}</li>
                    </ul>
                    <div class="shop-button">
                        @auth
                        <form action="{{ route('cart.add', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="theme-btn">
                                <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="theme-btn">
                            <i class="fa-solid fa-lock"></i> Login to Buy
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Feature Section -->
<section class="feature-section fix section-padding pt-0">
    <div class="container">
        <div class="feature-wrapper">
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".2s">
                <div class="icon"><i class="icon-icon-1"></i></div>
                <div class="content">
                    <h3>Return & Refund</h3>
                    <p>Money back guarantee</p>
                </div>
            </div>
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".4s">
                <div class="icon"><i class="icon-icon-2"></i></div>
                <div class="content">
                    <h3>Secure Payment</h3>
                    <p>Safe online transactions</p>
                </div>
            </div>
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".6s">
                <div class="icon"><i class="icon-icon-3"></i></div>
                <div class="content">
                    <h3>Quality Support</h3>
                    <p>Always online 24/7</p>
                </div>
            </div>
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".8s">
                <div class="icon"><i class="icon-icon-4"></i></div>
                <div class="content">
                    <h3>PDF Downloads</h3>
                    <p>Instant access after payment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Discover Your Favorite Author Books -->
<section class="shop-section section-padding fix pt-0">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title wow fadeInUp" data-wow-delay=".3s">
                <h2>Discover Your Favorite Books</h2>
            </div>
            <a href="{{ url('/shop') }}" class="theme-btn transparent-btn wow fadeInUp" data-wow-delay=".5s">
                Explore More <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
        <div class="book-shop-wrapper">
            @foreach($books->skip(4)->take(4) as $book)
            <div class="shop-box-items style-2 wow fadeInUp" data-wow-delay=".2s">
                <div class="book-thumb center">
                    <a href="{{ route('book.detail', $book->id) }}">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="height:200px; object-fit:cover;">
                        @else
                            <img src="{{ asset('frontasset/img/book/03.png') }}" alt="{{ $book->title }}">
                        @endif
                    </a>
                    <ul class="shop-icon d-grid justify-content-center align-items-center">
                        <li><a href="{{ route('book.detail', $book->id) }}"><i class="far fa-eye"></i></a></li>
                    </ul>
                    <div class="shop-button">
                        @auth
                        <form action="{{ route('cart.add', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="theme-btn">
                                <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="theme-btn">
                            <i class="fa-solid fa-lock"></i> Login to Buy
                        </a>
                        @endauth
                    </div>
                </div>
                <div class="shop-content">
                    <h5>{{ $book->category->name ?? 'Book' }}</h5>
                    <h3><a href="{{ route('book.detail', $book->id) }}">{{ Str::limit($book->title, 30) }}</a></h3>
                    <ul class="price-list">
                        <li>${{ number_format($book->price, 2) }}</li>
                    </ul>
                    <ul class="author-post">
                        <li class="authot-list">
                            <span class="content">{{ $book->author ?? 'Unknown' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            @endforeach
            <div class="cta-shop-box">
                <div class="girl-shape">
                    <img src="{{ asset('frontasset/img/boy-shape.png') }}" alt="shape-img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Discount Banner -->
<section class="cta-banner-section fix section-padding pt-0">
    <div class="container">
        <div class="cta-banner-wrapper style-2 section-padding bg-cover"
            style="background-image: url('{{ asset('frontasset/img/cta-banner2.jpg') }}');">
            <div class="overlay"></div>
            <div class="cta-content text-left">
                <h2 class="text-white mb-40 wow fadeInUp" data-wow-delay=".3s">
                    Get 25% discount in all <br> kind of super Selling
                </h2>
                <a href="{{ url('/shop') }}" class="theme-btn white-bg wow fadeInUp" data-wow-delay=".5s">
                    Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Competition Winners Section -->
@php
    $winners = \App\Models\CompetitionEntry::where('status', 'winner')
                ->with(['user', 'competition'])
                ->latest()->take(3)->get();
@endphp
@if($winners->count() > 0)
<section class="team-section fix section-padding pt-0">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">🏆 Competition Winners</h2>
            <p class="wow fadeInUp" data-wow-delay=".5s">Our talented writers who won the competitions</p>
        </div>
        <div class="row justify-content-center">
            @foreach($winners as $winner)
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                <div style="background:#fff; border-radius:12px; padding:30px; text-align:center; box-shadow:0 5px 20px rgba(0,0,0,0.08); margin-bottom:20px;">
                    <div style="width:70px; height:70px; background:linear-gradient(135deg,#f39c12,#e74c3c); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 15px;">
                        <i class="fa-solid fa-trophy" style="color:#fff; font-size:28px;"></i>
                    </div>
                    <h5 style="margin-bottom:5px;">{{ $winner->user->name ?? 'Anonymous' }}</h5>
                    <p style="color:#888; font-size:13px; margin-bottom:10px;">{{ $winner->competition->title ?? '' }}</p>
                    <span style="background:#27ae60; color:#fff; padding:4px 14px; border-radius:20px; font-size:12px;">Winner</span>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('competitions.index') }}" class="theme-btn">
                View All Competitions <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
    </div>
</section>
@endif

@endsection