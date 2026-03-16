@extends('layouts.frontlayout')
@section('title', 'FAQs - Bookle')
@section('frontcontent')

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>FAQs</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>FAQ</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<section class="faq-section fix section-padding">
    <div class="container">
        <div class="faq-wrapper">
            <div class="row g-4">

                <!-- Left Tabs -->
                <div class="col-lg-3">
                    <div class="faq-left">
                        <ul class="nav" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="#ordering" data-bs-toggle="tab" class="nav-link active" role="tab">
                                    Ordering Books
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="#pdf" data-bs-toggle="tab" class="nav-link" role="tab">
                                    PDF & Downloads
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="#competition" data-bs-toggle="tab" class="nav-link" role="tab">
                                    Competitions
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="#account" data-bs-toggle="tab" class="nav-link" role="tab">
                                    Account & Payment
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ Content -->
                <div class="col-lg-9">
                    <div class="tab-content">

                        {{-- Ordering Books --}}
                        <div id="ordering" class="tab-pane fade show active" role="tabpanel">
                            <div class="faq-content">
                                <div class="faq-accordion">
                                    <div class="accordion" id="acc1">
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#o1">
                                                    How can I purchase a book?
                                                </button>
                                            </h5>
                                            <div id="o1" class="accordion-collapse show" data-bs-parent="#acc1">
                                                <div class="accordion-body">
                                                    You need to register and login to purchase any book. Once logged in, browse our shop, add books to your cart, and proceed to checkout. You can pay online for PDF books or choose Cash on Delivery for Hard Copy and CD formats.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#o2">
                                                    What formats are available?
                                                </button>
                                            </h5>
                                            <div id="o2" class="accordion-collapse collapse" data-bs-parent="#acc1">
                                                <div class="accordion-body">
                                                    We offer three formats: PDF (instant digital download), Hard Copy (physical book delivered to your address), and CD. PDF books require online payment before download. Hard Copy and CD orders are delivered with Cash on Delivery option.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#o3">
                                                    Can I track my order?
                                                </button>
                                            </h5>
                                            <div id="o3" class="accordion-collapse collapse" data-bs-parent="#acc1">
                                                <div class="accordion-body">
                                                    Yes! After placing an order, go to "My Orders" in the navigation menu. You can see your order status (Pending, Processing, Shipped, Delivered) and payment status there.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#o4">
                                                    Do I need to register to browse books?
                                                </button>
                                            </h5>
                                            <div id="o4" class="accordion-collapse collapse" data-bs-parent="#acc1">
                                                <div class="accordion-body">
                                                    You can browse book titles and brief descriptions without registering. However, to purchase any book or view detailed descriptions, you must register and login to the website.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- PDF Downloads --}}
                        <div id="pdf" class="tab-pane fade" role="tabpanel">
                            <div class="faq-content">
                                <div class="faq-accordion">
                                    <div class="accordion" id="acc2">
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#p1">
                                                    When can I download a PDF book?
                                                </button>
                                            </h5>
                                            <div id="p1" class="accordion-collapse show" data-bs-parent="#acc2">
                                                <div class="accordion-body">
                                                    PDF books can only be accessed and downloaded after successful payment. Once payment is confirmed, a "Download PDF" button will appear in your "My Orders" page.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p2">
                                                    How many times can I download a PDF?
                                                </button>
                                            </h5>
                                            <div id="p2" class="accordion-collapse collapse" data-bs-parent="#acc2">
                                                <div class="accordion-body">
                                                    Once payment is confirmed, you can download your PDF book anytime from the "My Orders" section. Simply login and click the Download button.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p3">
                                                    What payment methods are accepted for PDF books?
                                                </button>
                                            </h5>
                                            <div id="p3" class="accordion-collapse collapse" data-bs-parent="#acc2">
                                                <div class="accordion-body">
                                                    We accept online card payments (Visa, MasterCard) for PDF books. Simply enter your card details on the checkout page and your order will be processed instantly.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Competitions --}}
                        <div id="competition" class="tab-pane fade" role="tabpanel">
                            <div class="faq-content">
                                <div class="faq-accordion">
                                    <div class="accordion" id="acc3">
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1">
                                                    Who can participate in competitions?
                                                </button>
                                            </h5>
                                            <div id="c1" class="accordion-collapse show" data-bs-parent="#acc3">
                                                <div class="accordion-body">
                                                    All registered users can participate in competitions. There are no charges for participation. Simply login, go to the Competitions page, and click Participate on any active competition.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2">
                                                    What is the time limit for essay writing?
                                                </button>
                                            </h5>
                                            <div id="c2" class="accordion-collapse collapse" data-bs-parent="#acc3">
                                                <div class="accordion-body">
                                                    Essay writing competitions have a time limit (usually 3 hours) from the moment you open the competition page. A timer will be displayed on your screen. If the time expires, you will not be able to submit your entry.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3">
                                                    What are the prizes?
                                                </button>
                                            </h5>
                                            <div id="c3" class="accordion-collapse collapse" data-bs-parent="#acc3">
                                                <div class="accordion-body">
                                                    Prizes vary per competition and are mentioned on each competition's page. Winners receive prizes such as books, certificates, and cash rewards. Winners are also featured on our website!
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Account & Payment --}}
                        <div id="account" class="tab-pane fade" role="tabpanel">
                            <div class="faq-content">
                                <div class="faq-accordion">
                                    <div class="accordion" id="acc4">
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#a1">
                                                    How do I create an account?
                                                </button>
                                            </h5>
                                            <div id="a1" class="accordion-collapse show" data-bs-parent="#acc4">
                                                <div class="accordion-body">
                                                    Click on "Register" in the top navigation. Fill in your name, email, and password. Once registered, you can immediately login and start purchasing books or participating in competitions.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mb-3">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a2">
                                                    Is my payment information secure?
                                                </button>
                                            </h5>
                                            <div id="a2" class="accordion-collapse collapse" data-bs-parent="#acc4">
                                                <div class="accordion-body">
                                                    Yes, all payments are processed securely. We accept Visa and MasterCard. Your payment information is encrypted and never stored on our servers.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h5 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a3">
                                                    How do I contact support?
                                                </button>
                                            </h5>
                                            <div id="a3" class="accordion-collapse collapse" data-bs-parent="#acc4">
                                                <div class="accordion-body">
                                                    You can reach us through our Contact page, by email at info@example.com, or by phone at +208-555-0112. Our support team is available Sunday to Friday, 9 AM to 6 PM.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection