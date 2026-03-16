@extends('layouts.frontlayout')
@section('title', 'Shop - Bookle')
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>Shop</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Shop</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Shop Section -->
<section class="shop-section fix section-padding">
    <div class="container">
        <div class="shop-default-wrapper">
            <div class="row">

                {{-- Top bar --}}
                <div class="col-12">
                    <div class="woocommerce-notices-wrapper wow fadeInUp" data-wow-delay=".3s">
                        <p>Showing {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} of {{ $books->total() }} Results</p>
                        <div class="form-clt">
                            <form method="GET" action="{{ url('/shop') }}" id="sortForm">
                                {{-- Keep existing filters --}}
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                                <input type="hidden" name="format" value="{{ request('format') }}">
                                <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                                <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                                <select name="sort" class="nice-select" onchange="document.getElementById('sortForm').submit()">
                                    <option value="">Default Sorting</option>
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Sort by Latest</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="col-xl-3 col-lg-4 order-2 order-md-1 wow fadeInUp" data-wow-delay=".3s">
                    <div class="main-sidebar">

                        {{-- Search --}}
                        <div class="single-sidebar-widget">
                            <div class="wid-title"><h5>Search</h5></div>
                            <form action="{{ url('/shop') }}" method="GET" class="search-toggle-box">
                                <div class="input-area search-container">
                                    <input class="search-input" type="text" name="search" placeholder="Search books..." value="{{ request('search') }}">
                                    <button class="cmn-btn search-icon" type="submit">
                                        <i class="far fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Categories --}}
                        <div class="single-sidebar-widget">
                            <div class="wid-title"><h5>Categories</h5></div>
                            <div class="categories-list">
                                <ul>
                                    <li>
                                        <a href="{{ url('/shop') }}" class="{{ !request('category_id') ? 'text-primary fw-bold' : '' }}">
                                            All Categories
                                        </a>
                                    </li>
                                    @foreach($categories as $cat)
                                    <li>
                                        <a href="{{ url('/shop?category_id=' . $cat->id) }}"
                                           class="{{ request('category_id') == $cat->id ? 'text-primary fw-bold' : '' }}">
                                            <i class="fa-solid fa-chevron-right me-1" style="font-size:10px;"></i>
                                            {{ $cat->name }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Format Filter --}}
                        <div class="single-sidebar-widget">
                            <div class="wid-title"><h5>Book Format</h5></div>
                            <div class="categories-list">
                                <ul>
                                    <li><a href="{{ url('/shop') }}" class="{{ !request('format') ? 'text-primary fw-bold' : '' }}">All Formats</a></li>
                                    <li><a href="{{ url('/shop?format=PDF') }}" class="{{ request('format') == 'PDF' ? 'text-primary fw-bold' : '' }}"><i class="fa-solid fa-file-pdf me-1" style="color:#e74c3c;"></i> PDF</a></li>
                                    <li><a href="{{ url('/shop?format=Hard Copy') }}" class="{{ request('format') == 'Hard Copy' ? 'text-primary fw-bold' : '' }}"><i class="fa-solid fa-book me-1" style="color:#3498db;"></i> Hard Copy</a></li>
                                    <li><a href="{{ url('/shop?format=CD') }}" class="{{ request('format') == 'CD' ? 'text-primary fw-bold' : '' }}"><i class="fa-solid fa-compact-disc me-1" style="color:#9b59b6;"></i> CD</a></li>
                                </ul>
                            </div>
                        </div>

                        {{-- Price Filter --}}
                        <div class="single-sidebar-widget mb-50">
                            <div class="wid-title"><h5>Filter By Price</h5></div>
                            <form action="{{ url('/shop') }}" method="GET">
                                @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                                @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                                @if(request('format')) <input type="hidden" name="format" value="{{ request('format') }}"> @endif
                                <div class="range__barcustom">
                                    <div class="mt-3">
                                        <div class="mb-2">
                                            <label style="font-size:13px; color:#666;">Min Price ($)</label>
                                            <input type="number" name="min_price" value="{{ request('min_price', 0) }}" style="width:100%; padding:6px 10px; border:1px solid #ddd; border-radius:6px; margin-top:4px;">
                                        </div>
                                        <div class="mb-3">
                                            <label style="font-size:13px; color:#666;">Max Price ($)</label>
                                            <input type="number" name="max_price" value="{{ request('max_price', 10000) }}" style="width:100%; padding:6px 10px; border:1px solid #ddd; border-radius:6px; margin-top:4px;">
                                        </div>
                                        <button type="submit" class="theme-btn w-100" style="font-size:13px;">
                                            <i class="fa-solid fa-filter me-1"></i> Apply Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Clear Filters --}}
                        @if(request()->anyFilled(['search','category_id','format','min_price','max_price']))
                        <div class="single-sidebar-widget">
                            <a href="{{ url('/shop') }}" class="theme-btn w-100 text-center" style="font-size:13px;">
                                <i class="fa-solid fa-xmark me-1"></i> Clear All Filters
                            </a>
                        </div>
                        @endif

                    </div>
                </div>

                {{-- Books Grid --}}
                <div class="col-xl-9 col-lg-8 order-1 order-md-2">
                    @if($books->count() > 0)
                    <div class="row">
                        @foreach($books as $book)
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                            <div class="shop-box-items">
                                <div class="book-thumb center">
                                    <a href="{{ route('book.detail', $book->id) }}">
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="height:200px; object-fit:cover;">
                                        @else
                                            <img src="{{ asset('frontasset/img/book/01.png') }}" alt="{{ $book->title }}">
                                        @endif
                                    </a>
                                    {{-- Format Badge --}}
                                    <ul class="post-box">
                                        <li style="background:{{ $book->format == 'PDF' ? '#6366f1' : ($book->format == 'CD' ? '#9b59b6' : '#27ae60') }};">
                                            {{ $book->format }}
                                        </li>
                                    </ul>
                                    <ul class="shop-icon d-grid justify-content-center align-items-center">
                                        <li>
                                            <a href="{{ route('book.detail', $book->id) }}">
                                                <i class="far fa-eye"></i>
                                            </a>
                                        </li>
                                        @auth
                                        <li>
                                            <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" style="background:none; border:none; color:inherit; cursor:pointer; padding:0;">
                                                    <i class="fa-solid fa-basket-shopping"></i>
                                                </button>
                                            </form>
                                        </li>
                                        @endauth
                                    </ul>
                                </div>
                                <div class="shop-content">
                                    <p style="font-size:11px; color:#999; margin-bottom:3px;">{{ $book->category->name ?? '' }}</p>
                                    <h3><a href="{{ route('book.detail', $book->id) }}">{{ Str::limit($book->title, 30) }}</a></h3>
                                    <ul class="price-list">
                                        <li>${{ number_format($book->price, 2) }}</li>
                                        <li><i class="fa-solid fa-star"></i> {{ $book->author }}</li>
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
                        </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="page-nav-wrap text-center mt-4">
                        {{ $books->links() }}
                    </div>

                    @else
                    <div class="text-center py-5">
                        <i class="fa-solid fa-book-open" style="font-size:60px; color:#ddd;"></i>
                        <h3 class="mt-3" style="color:#999;">No books found!</h3>
                        <a href="{{ url('/shop') }}" class="theme-btn mt-3">Clear Filters <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>

@endsection