@extends('layouts.frontlayout')
@section('title', $book->title)
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>Book Details</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>{{ $book->title }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Shop Details Section -->
<section class="shop-details-section fix section-padding">
    <div class="container">
        <div class="shop-details-wrapper">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="shop-details-image">
                        <div class="shop-details-thumb">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="width:100%; object-fit:cover;">
                            @else
                                <img src="{{ asset('frontasset/img/shop-details/01.png') }}" alt="img">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="shop-details-content">
                        <div class="title-wrapper">
                            <h2>{{ $book->title }}</h2>
                            <h5>{{ $book->category->name ?? 'General' }}</h5>
                        </div>
                        <p>{{ $book->description }}</p>
                        <div class="price-list">
                            <h3>${{ $book->price }}</h3>
                        </div>

                        <div class="cart-wrapper">
                            @auth
                                <form action="{{ route('cart.add', $book->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="theme-btn">
                                        <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="theme-btn">
                                    <i class="fa-solid fa-basket-shopping"></i> Login to Buy
                                </a>
                            @endauth
                        </div>

                        <div class="category-box mt-4">
                            <div class="category-list">
                                <ul>
                                    <li><span>Author:</span> {{ $book->author }}</li>
                                    <li><span>Category:</span> {{ $book->category->name ?? 'General' }}</li>
                                </ul>
                                <ul>
                                    <li><span>Format:</span> {{ $book->format }}</li>
                                    <li><span>Price:</span> ${{ $book->price }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="box-check mt-3">
                            <div class="check-list">
                                <ul>
                                    <li><i class="fa-solid fa-check"></i> Free shipping orders from $150</li>
                                    <li><i class="fa-solid fa-check"></i> 30 days exchange & return</li>
                                </ul>
                                <ul>
                                    <li><i class="fa-solid fa-check"></i> Safe & Secure online shopping</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Description Tab --}}
            <div class="single-tab section-padding pb-0">
                <ul class="nav mb-5" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="#description" data-bs-toggle="tab" class="nav-link ps-0 active">
                            <h6>Description</h6>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="description" class="tab-pane fade show active" role="tabpanel">
                        <div class="description-items">
                            <p>{{ $book->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Related Books --}}
@if($relatedBooks->count() > 0)
<section class="top-ratting-book-section fix section-padding pt-0">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">Related Books</h2>
        </div>
        <div class="swiper book-slider">
            <div class="swiper-wrapper">
                @foreach($relatedBooks as $related)
                <div class="swiper-slide">
                    <div class="shop-box-items style-2">
                        <div class="book-thumb center">
                            <a href="{{ route('book.detail', $related->id) }}">
                                @if($related->cover_image)
                                    <img src="{{ asset('storage/' . $related->cover_image) }}" alt="{{ $related->title }}" style="height:200px; object-fit:cover;">
                                @else
                                    <img src="{{ asset('frontasset/img/book/01.png') }}" alt="img">
                                @endif
                            </a>
                        </div>
                        <div class="shop-content">
                            <h5>{{ $related->category->name ?? '' }}</h5>
                            <h3><a href="{{ route('book.detail', $related->id) }}">{{ $related->title }}</a></h3>
                            <ul class="price-list"><li>${{ $related->price }}</li></ul>
                            <ul class="author-post">
                                <li class="authot-list"><span class="content">{{ $related->author }}</span></li>
                            </ul>
                        </div>
                        <div class="shop-button">
                            @auth
                                <form action="{{ route('cart.add', $related->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="theme-btn">
                                        <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('book.detail', $related->id) }}" class="theme-btn">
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
@endif

@endsection