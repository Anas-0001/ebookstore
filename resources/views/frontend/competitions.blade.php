@extends('layouts.frontlayout')
@section('title', 'Competitions - Bookle')
@section('frontcontent')

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>Competitions</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Competitions</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Competitions Section -->
<section class="shop-section section-padding fix">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        {{-- Active & Upcoming Competitions --}}
        <div class="row mb-5">
            <div class="col-12 mb-4">
                <h3 style="color:#1a1a2e; font-weight:700;">Active Competitions</h3>
                <hr>
            </div>

            @forelse($competitions as $comp)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100" style="border-radius:12px; box-shadow:0 2px 15px rgba(0,0,0,0.08); border:none;">
                    <div class="card-body p-4">
                        {{-- Status Badge --}}
                        @php
                            $color = match($comp->status) {
                                'Active'   => '#27ae60',
                                'Upcoming' => '#f39c12',
                                'Closed'   => '#e74c3c',
                                default    => '#95a5a6'
                            };
                        @endphp
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span style="background:{{ $color }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600;">
                                {{ $comp->status }}
                            </span>
                            <span style="background:#f0f4ff; color:#6366f1; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;">
                                {{ $comp->type }}
                            </span>
                        </div>

                        <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:10px;">{{ $comp->title }}</h5>

                        @if($comp->topic)
                        <p style="font-size:13px; color:#666; margin-bottom:8px;">
                            <i class="fa-solid fa-lightbulb me-1" style="color:#f39c12;"></i>
                            <strong>Topic:</strong> {{ $comp->topic }}
                        </p>
                        @endif

                        @if($comp->prize)
                        <p style="font-size:13px; color:#666; margin-bottom:8px;">
                            <i class="fa-solid fa-trophy me-1" style="color:#f1c40f;"></i>
                            <strong>Prize:</strong> {{ $comp->prize }}
                        </p>
                        @endif

                        <p style="font-size:13px; color:#666; margin-bottom:8px;">
                            <i class="fa-solid fa-calendar me-1" style="color:#3498db;"></i>
                            {{ $comp->start_date->format('d M Y') }} - {{ $comp->end_date->format('d M Y') }}
                        </p>

                        <p style="font-size:13px; color:#666; margin-bottom:15px;">
                            <i class="fa-solid fa-users me-1" style="color:#9b59b6;"></i>
                            {{ $comp->entries_count }} Submissions
                        </p>

                        @if($comp->status === 'Active')
                            @auth
                                <a href="{{ route('competitions.show', $comp->id) }}" class="theme-btn w-100 text-center">
                                    Participate <i class="fa-solid fa-arrow-right-long"></i>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="theme-btn w-100 text-center">
                                    <i class="fa-solid fa-lock me-1"></i> Login to Participate
                                </a>
                            @endauth
                        @else
                            <button class="theme-btn w-100 text-center" disabled style="opacity:0.6; cursor:not-allowed;">
                                {{ $comp->status == 'Upcoming' ? 'Coming Soon' : 'Closed' }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-trophy" style="font-size:60px; color:#ddd;"></i>
                <h3 class="mt-3" style="color:#999;">No competitions available right now!</h3>
            </div>
            @endforelse
        </div>

        {{-- Winners Section --}}
        @if($winners->count() > 0)
        <div class="row">
            <div class="col-12 mb-4">
                <h3 style="color:#1a1a2e; font-weight:700;">🏆 Recent Winners</h3>
                <hr>
            </div>
            @foreach($winners as $winner)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card" style="border-radius:12px; border:2px solid #f1c40f; box-shadow:0 2px 15px rgba(241,196,15,0.2);">
                    <div class="card-body p-4 text-center">
                        <div style="width:60px; height:60px; background:#f1c40f; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 15px;">
                            <i class="fa-solid fa-trophy" style="font-size:24px; color:#fff;"></i>
                        </div>
                        <h6 style="font-weight:700;">{{ $winner->user->name }}</h6>
                        <p style="font-size:13px; color:#666; margin-bottom:5px;">{{ $winner->competition->title }}</p>
                        <p style="font-size:12px; color:#999;">{{ $winner->competition->type }}</p>
                        @if($winner->competition->prize)
                        <span style="background:#f1c40f; color:#fff; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600;">
                            {{ $winner->competition->prize }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

@endsection