@extends('layouts.frontlayout')
@section('title', 'Author Profile - Bookle')
@section('frontcontent')

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>About The Creator</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Creator Profile</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Creator Details Section -->
<section class="team-details-section fix section-padding">
    <div class="container">
        <div class="team-details-wrapper">
            <div style="display:flex; align-items:flex-start; gap:40px; flex-wrap:wrap; position:relative;">

                {{-- Image --}}
                <div class="wow fadeInUp" data-wow-delay=".3s" style="flex-shrink:0;">
                    <img src="{{ asset('frontasset/img/team/anas.jpeg') }}" alt="Anas Sheikh"
                         style="width:280px; height:320px; object-fit:cover; border-radius:12px; display:block;">
                </div>

                {{-- Content --}}
                <div class="wow fadeInUp" data-wow-delay=".5s" style="flex:1; min-width:260px; padding-top:10px;">
                    <h3 style="font-size:28px; font-weight:700; margin-bottom:4px;">Anas Sheikh</h3>
                    <span style="color:#888; font-size:15px;">Karachi, Pakistan</span>
                    <br>
                    <span style="display:inline-block; margin-top:8px; background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:5px 16px; border-radius:20px; font-size:13px; font-weight:600;">
                        🚀 Web Developer & Founder — Bookle Store
                    </span>

                    {{-- Social Icons --}}
                    <div style="display:flex; gap:12px; margin-top:20px; flex-wrap:wrap;">
                        <a href="https://www.instagram.com/sheeikh.___" target="_blank"
                           style="width:42px; height:42px; border-radius:50%; background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/923343613962" target="_blank"
                           style="width:42px; height:42px; border-radius:50%; background:#25D366; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://x.com/AnasSheikh_00" target="_blank"
                           style="width:42px; height:42px; border-radius:50%; background:#000; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>

                    <p style="margin-top:24px; line-height:1.9; color:#555; font-size:15px;">
                        Anas Sheikh is a passionate and talented Web Developer from Karachi, Pakistan.
                        He designed and developed <strong>Bookle</strong> — a complete Online E-Book Store System —
                        as part of his project at <strong>Aptech Computer Education</strong>.
                        With a strong passion for technology and innovation, Anas aims to build
                        digital solutions that make everyday life easier and more connected.
                        He specializes in full-stack web development using modern frameworks and loves
                        turning ideas into reality through code.
                    </p>

                    {{-- Counters --}}
                    <div style="display:flex; gap:40px; margin-top:30px; flex-wrap:wrap;">
                        <div style="text-align:center;">
                            <h2 style="font-size:36px; font-weight:700; margin:0; color:#667eea;"><span class="count">1</span>+</h2>
                            <p style="margin:4px 0 0; color:#888; font-size:13px;">Projects</p>
                        </div>
                        <div style="text-align:center;">
                            <h2 style="font-size:36px; font-weight:700; margin:0; color:#667eea;"><span class="count">24</span>+</h2>
                            <p style="margin:4px 0 0; color:#888; font-size:13px;">Books Added</p>
                        </div>
                        <div style="text-align:center;">
                            <h2 style="font-size:36px; font-weight:700; margin:0; color:#667eea;"><span class="count">100</span>%</h2>
                            <p style="margin:4px 0 0; color:#888; font-size:13px;">Dedication</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Books Section -->
<section class="shop-section section-padding fix pt-0">
    <div class="container">
        <div class="section-title wow fadeInUp" data-wow-delay=".3s">
            <h2>Books Available on Bookle</h2>
        </div>
        <div class="swiper book-slider">
            <div class="swiper-wrapper">
                @php
                    $authorBooks = \App\Models\Book::latest()->take(6)->get();
                @endphp
                @foreach($authorBooks as $book)
                <div class="swiper-slide">
                    <div class="shop-box-items style-2">
                        <div class="book-thumb center">
                            <a href="{{ route('book.detail', $book->id) }}">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="height:200px; object-fit:cover;">
                                @else
                                    <img src="{{ asset('frontasset/img/book/01.png') }}" alt="{{ $book->title }}">
                                @endif
                            </a>
                            <ul class="shop-icon d-grid justify-content-center align-items-center">
                                <li><a href="{{ route('book.detail', $book->id) }}"><i class="far fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h5>{{ $book->category->name ?? 'Book' }}</h5>
                            <h3><a href="{{ route('book.detail', $book->id) }}">{{ Str::limit($book->title, 25) }}</a></h3>
                            <ul class="price-list">
                                <li>${{ number_format($book->price, 2) }}</li>
                            </ul>
                        </div>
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
    </div>
</section>

@endsection