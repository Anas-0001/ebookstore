@extends('layouts.frontlayout')
@section('title', 'Checkout - Bookle')
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>Checkout</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Checkout</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Section -->
<section class="checkout-section fix section-padding">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        {{-- Check karo cart mein PDF hai ya nahi --}}
        @php
            $hasPdf = false;
            foreach($cart as $id => $item) {
                if(isset($item['format']) && $item['format'] === 'PDF') {
                    $hasPdf = true;
                    break;
                }
            }
        @endphp

        <div class="row g-5">
            <!-- Billing Form -->
            <div class="col-lg-9">
                <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                    @csrf
                    <div class="checkout-single-wrapper">
                        <div class="checkout-single boxshado-single">
                            <h4>Billing Details</h4>
                            <div class="checkout-single-form">
                                <div class="row g-4">
                                    <div class="col-lg-6">
                                        <div class="input-single">
                                            <span>First Name*</span>
                                            <input type="text" name="name" required placeholder="Full Name" value="{{ auth()->user()->name }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input-single">
                                            <span>Phone*</span>
                                            <input type="text" name="phone" required placeholder="Phone Number">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input-single">
                                            <span>Email Address*</span>
                                            <input type="email" name="email" placeholder="Email" value="{{ auth()->user()->email }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input-single">
                                            <span>Street Address*</span>
                                            <input type="text" name="address" required placeholder="Home number and street name">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input-single">
                                            <span>Town / City*</span>
                                            <input type="text" name="city" placeholder="City">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input-single">
                                            <span>Order Notes (optional)</span>
                                            <textarea name="notes" placeholder="Notes about your order, e.g special notes for delivery."></textarea>
                                        </div>
                                    </div>

                                    {{-- PDF hai toh fake payment form dikhao --}}
                                    @if($hasPdf)
                                    <div class="col-lg-12">
                                        <div style="background:#f8f9ff; border:2px solid #6366f1; border-radius:12px; padding:25px;">
                                            <h5 style="color:#6366f1; margin-bottom:20px;"><i class="fa-solid fa-credit-card me-2"></i>Card Payment</h5>
                                            <div class="row g-3">
                                                <div class="col-lg-12">
                                                    <div class="input-single">
                                                        <span>Card Number*</span>
                                                        <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCard(this)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="input-single">
                                                        <span>Expiry Date*</span>
                                                        <input type="text" name="card_expiry" placeholder="MM / YY" maxlength="7" oninput="formatExpiry(this)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="input-single">
                                                        <span>CVV*</span>
                                                        <input type="password" name="card_cvv" placeholder="123" maxlength="3">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="input-single">
                                                        <span>Name on Card*</span>
                                                        <input type="text" name="card_name" placeholder="Name as on card">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 d-flex gap-2 align-items-center">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" height="25" alt="visa">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="25" alt="mastercard">
                                                <span style="font-size:12px; color:#999; margin-left:5px;"><i class="fa-solid fa-lock" style="color:#27ae60;"></i> Secure Payment</span>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="payment_method" value="Online Payment">
                                    @else
                                    <input type="hidden" name="payment_method" value="Cash on Delivery">
                                    @endif

                                    <div class="col-lg-12">
                                        <button type="submit" class="theme-btn">
                                            @if($hasPdf)
                                                Pay Now <i class="fa-solid fa-lock"></i>
                                            @else
                                                Place Order <i class="fa-solid fa-arrow-right-long"></i>
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-3">
                <div class="checkout-order-area">
                    <h3>Your Order</h3>
                    <div class="product-checout-area">
                        <div class="checkout-item d-flex align-items-center justify-content-between">
                            <p><strong>Product</strong></p>
                            <p><strong>Subtotal</strong></p>
                        </div>

                        @php $total = 0; @endphp
                        @foreach($cart as $id => $item)
                        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                        <div class="checkout-item d-flex align-items-center justify-content-between">
                            <p>
                                {{ $item['title'] }} x{{ $item['quantity'] }}
                                @if(isset($item['format']) && $item['format'] === 'PDF')
                                    <span style="background:#6366f1; color:#fff; font-size:10px; padding:1px 6px; border-radius:10px; margin-left:4px;">PDF</span>
                                @endif
                            </p>
                            <p>${{ number_format($subtotal, 2) }}</p>
                        </div>
                        @endforeach

                        <div class="checkout-item d-flex align-items-center justify-content-between">
                            <p>Shipping</p>
                            <p>Free</p>
                        </div>

                        <div class="checkout-item d-flex align-items-center justify-content-between">
                            <p><strong>Total</strong></p>
                            <p><strong>${{ number_format($total, 2) }}</strong></p>
                        </div>

                        <div class="checkout-item-2 mt-3">
                            @if($hasPdf)
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-credit-card me-2" style="color:#6366f1;"></i>
                                    <label style="color:#6366f1; font-weight:600;">Online Card Payment</label>
                                </div>
                            @else
                                <div class="form-check-3 d-flex align-items-center from-customradio-2">
                                    <input class="form-check-input" type="radio" name="payment" id="cod" checked>
                                    <label class="form-check-label" for="cod">Cash on Delivery</label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
function formatCard(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = val.replace(/(.{4})/g, '$1 ').trim();
}
function formatExpiry(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 4);
    if (val.length >= 2) val = val.substring(0,2) + ' / ' + val.substring(2);
    input.value = val;
}
</script>

@endsection