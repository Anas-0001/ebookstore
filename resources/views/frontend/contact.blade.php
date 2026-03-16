@extends('layouts.frontlayout')
@section('title', 'Contact Us - Bookle')
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>Contact Us</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Contact Section -->
<section class="contact-section fix section-padding">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        <div class="contact-wrapper">
            <div class="row g-4 align-items-center">

                <!-- Left Info -->
                <div class="col-lg-4">
                    <div class="contact-left-items">
                        <div class="contact-info-area-2">
                            <div class="contact-info-items mb-4">
                                <div class="icon">
                                    <i class="icon-icon-10"></i>
                                </div>
                                <div class="content">
                                    <p>Call Us 7/24</p>
                                    <h3><a href="tel:+2085550112">+208-555-0112</a></h3>
                                </div>
                            </div>
                            <div class="contact-info-items mb-4">
                                <div class="icon">
                                    <i class="icon-icon-11"></i>
                                </div>
                                <div class="content">
                                    <p>Make a Quote</p>
                                    <h3><a href="mailto:info@example.com">info@example.com</a></h3>
                                </div>
                            </div>
                            <div class="contact-info-items border-none">
                                <div class="icon">
                                    <i class="icon-icon-12"></i>
                                </div>
                                <div class="content">
                                    <p>Location</p>
                                    <h3>4517 Washington ave.</h3>
                                </div>
                            </div>
                        </div>
                        <div class="video-image mt-4">
                            <img src="{{ asset('frontasset/img/contact.jpg') }}" alt="img">
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-content">
                        <h2>Ready to Get Started?</h2>
                        <p>Have questions about our books or services? We'd love to hear from you. Send us a message and we'll get back to you as soon as possible.</p>

                        <form action="{{ route('contact.submit') }}" method="POST" class="contact-form-items">
                            @csrf
                            <div class="row g-4">
                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                                    <div class="form-clt">
                                        <span>Your name*</span>
                                        <input type="text" name="name" placeholder="Your Name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <span>Your Email*</span>
                                        <input type="email" name="email" placeholder="Your Email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".6s">
                                    <div class="form-clt">
                                        <span>Subject*</span>
                                        <input type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}" required>
                                        @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".7s">
                                    <div class="form-clt">
                                        <span>Write Message*</span>
                                        <textarea name="message" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                                        @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-lg-7 wow fadeInUp" data-wow-delay=".9s">
                                    <button type="submit" class="theme-btn">
                                        Send Message <i class="fa-solid fa-arrow-right-long"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<div class="map-section">
    <div class="map-items">
        <div class="googpemap">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6678.7619084840835!2d144.9618311901502!3d-37.81450084255415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642b4758afc1d%3A0x3119cc820fdfc62e!2sEnvato!5e0!3m2!1sen!2sbd!4v1641984054261!5m2!1sen!2sbd"
                style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</div>

@endsection