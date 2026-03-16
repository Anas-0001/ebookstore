@extends('layouts.frontlayout')
@section('title', 'Cart - Bookle')
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>Cart</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Cart</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Cart Section -->
<div class="cart-section section-padding">
    <div class="container">

        @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if(count($cart) > 0)
        <div class="main-cart-wrapper">
            <div class="row g-5">
                <div class="col-xl-9">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $item)
                                <tr data-id="{{ $id }}">
                                    <td>
                                        <span class="d-flex gap-3 align-items-center">
                                            <span class="cart">
                                                @if($item['cover'])
                                                <img src="{{ asset('storage/' . $item['cover']) }}" alt="img"
                                                    style="width:60px; height:80px; object-fit:cover;">
                                                @else
                                                <img src="{{ asset('frontasset/img/shop-cart/01.png') }}" alt="img"
                                                    style="width:60px;">
                                                @endif
                                            </span>
                                            <span class="cart-title">{{ $item['title'] }}</span>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="cart-price">${{ $item['price'] }}</span>
                                    </td>
                                    <!-- <td>
                                        <form action="{{ route('cart.update', $id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <span class="quantity-basket">
                                                <span class="qty">
                                                    <button type="button" class="qtyminus"
                                                        onclick="this.nextElementSibling.stepDown(); this.closest('form').submit()">−</button>
                                                    <input type="number" name="quantity" min="1" max="10"
                                                        value="{{ $item['quantity'] }}"
                                                        onchange="this.closest('form').submit()">
                                                    <button type="button" class="qtyplus"
                                                        onclick="this.previousElementSibling.stepUp(); this.closest('form').submit()">+</button>
                                                </span>
                                            </span>
                                        </form>
                                    </td> -->
                                    <td>
    <span class="quantity-basket">
        <span class="qty">
            <button type="button" class="qtyminus">−</button>

            <input type="number" class="quantity-input"
                   data-id="{{ $id }}"
                   min="1" max="10"
                   value="{{ $item['quantity'] }}">

            <button type="button" class="qtyplus">+</button>
        </span>
    </span>
</td>
                                    <td>
                                        <span    class="subtotal-price item-subtotal">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                        <!-- <span class="subtotal-price item-subtotal"></span> -->
                                    </td>
                                    <td>

                                        <button class="btn btn-danger btn-sm delete-item" data-id="{{ $id }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                    <!-- <td>
                                        
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td> -->
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="cart-wrapper-footer">
                        <a href="{{ url('/') }}" class="theme-btn">
                            <i class="fa-solid fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>

                <div class="col-xl-3">
                    <div class="table-responsive ">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Cart Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="d-flex gap-5 align-items-center justify-content-between">
                                            <span class="sub-title">Subtotal:</span>
                                            <span class="sub-price cart-subtotal">
                                                ${{ number_format(array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart)), 2) }}
                                            </span>
                                            <!-- <span class="sub-price cart-subtotal"></span> -->
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="d-flex gap-5 align-items-center justify-content-between">
                                            <span class="sub-title">Shipping:</span>
                                            <span class="sub-text">Free</span>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="d-flex gap-5 align-items-center justify-content-between">
                                            <span class="sub-title">Total:</span>
                                            <span class="sub-price sub-price-total cart-total">
                                                ${{ number_format(array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart)), 2) }}
                                            </span>
                                            <!-- <span class="sub-price sub-price-total "></span> -->
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="{{ route('checkout.index') }}" class="theme-btn">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <h3>Your cart is empty!</h3>
            <a href="{{ url('/') }}" class="theme-btn mt-3">Continue Shopping</a>
        </div>
        @endif

    </div>
</div>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
});

// Quantity Update
$('.qtyplus, .qtyminus').click(function(){

let row = $(this).closest('tr');
let id = row.data('id');
let input = row.find('.quantity-input');

if($(this).hasClass('qtyplus')){
    input.val(parseInt(input.val()) + 1);
}else{
    if(input.val() > 1){
        input.val(parseInt(input.val()) - 1);
    }
}

updateCart(id, input.val(), row);
});


$('.quantity-input').change(function(){

let row = $(this).closest('tr');
let id = row.data('id');
let qty = $(this).val();

updateCart(id, qty, row);
});


function updateCart(id, quantity, row){

$.ajax({
    url: '/cart/update/' + id,
    method: "PATCH",
    data: {
        quantity: quantity
    },
    success: function(response){

        row.find('.item-subtotal').text('$' + response.itemSubtotal);
        $('.cart-subtotal').text('$' + response.cartTotal);
        $('.cart-total').text('$' + response.cartTotal);

    }
});

}


$('.delete-item').click(function() {

    let row = $(this).closest('tr');
    let id = $(this).data('id');

    $.ajax({
        url: '/cart/remove/' + id,
        method: "DELETE",

        success: function(response) {

            row.remove();

            $('.cart-subtotal').text('$' + response.cartTotal);
            $('.cart-total').text('$' + response.cartTotal);

        }
    });

});
</script>


@endsection