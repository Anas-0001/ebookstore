@extends('layouts.frontlayout')
@section('title', 'My Orders - Bookle')
@section('frontcontent')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>My Orders</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>My Orders</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Orders Section -->
<section class="shop-section section-padding fix">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
            <div class="col-12 mb-4">
                <div class="card" style="border-radius:12px; box-shadow: 0 2px 15px rgba(0,0,0,0.08);">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background:#f8f9fa; border-radius:12px 12px 0 0; padding:15px 20px;">
                        <div>
                            <span style="font-size:14px; color:#666;">Order #{{ $order->id }}</span>
                            <span class="ms-3" style="font-size:13px; color:#999;">{{ $order->created_at->format('d M, Y') }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            @php
                                $statusColor = match($order->status) {
                                    'Pending'    => '#f39c12',
                                    'Processing' => '#3498db',
                                    'Shipped'    => '#9b59b6',
                                    'Delivered'  => '#27ae60',
                                    'Cancelled'  => '#e74c3c',
                                    default      => '#95a5a6'
                                };
                                $payColor = $order->payment_status == 'Paid' ? '#27ae60' : '#f39c12';
                            @endphp
                            <span style="background:{{ $statusColor }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                {{ $order->status }}
                            </span>
                            <span style="background:{{ $payColor }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                {{ $order->payment_status }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body" style="padding:20px;">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr style="font-size:13px; color:#666;">
                                        <th>Book</th>
                                        <th>Format</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($item->book && $item->book->cover_image)
                                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" style="width:45px; height:60px; object-fit:cover; border-radius:4px;">
                                                @else
                                                    <img src="{{ asset('frontasset/img/book/01.png') }}" style="width:45px; height:60px; object-fit:cover; border-radius:4px;">
                                                @endif
                                                <div>
                                                    <p class="mb-0" style="font-weight:600; font-size:14px;">{{ $item->book->title ?? 'N/A' }}</p>
                                                    <p class="mb-0" style="font-size:12px; color:#999;">{{ $item->book->author ?? '' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="vertical-align:middle;">
                                            @if($item->book && $item->book->format === 'PDF')
                                                <span style="background:#6366f1; color:#fff; font-size:11px; padding:2px 8px; border-radius:10px;">PDF</span>
                                            @else
                                                <span style="background:#64748b; color:#fff; font-size:11px; padding:2px 8px; border-radius:10px;">{{ $item->book->format ?? 'N/A' }}</span>
                                            @endif
                                        </td>
                                        <td style="vertical-align:middle;">${{ number_format($item->price, 2) }}</td>
                                        <td style="vertical-align:middle;">{{ $item->quantity }}</td>
                                        <td style="vertical-align:middle; font-weight:600;">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                        <td style="vertical-align:middle;">
                                            {{-- PDF hai aur payment Paid hai toh Download button --}}
                                            @if($item->book && $item->book->format === 'PDF' && $order->payment_status === 'Paid')
                                                <a href="{{ route('pdf.download', ['orderId' => $order->id, 'bookId' => $item->book_id]) }}"
                                                   style="background:#27ae60; color:#fff; padding:6px 14px; border-radius:8px; font-size:12px; font-weight:600; text-decoration:none; display:inline-block;">
                                                    <i class="fa-solid fa-download me-1"></i> Download PDF
                                                </a>
                                            @elseif($item->book && $item->book->format === 'PDF' && $order->payment_status !== 'Paid')
                                                <span style="color:#f39c12; font-size:12px;"><i class="fa-solid fa-lock me-1"></i>Payment Pending</span>
                                            @else
                                                <span style="color:#999; font-size:12px;">Physical Delivery</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end" style="font-weight:700;">Total:</td>
                                        <td colspan="2" style="font-weight:700; color:#e74c3c; font-size:16px;">${{ number_format($order->total_price, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="mt-3" style="font-size:13px; color:#666;">
                            <i class="fa-solid fa-credit-card me-1"></i> Payment: {{ $order->payment_method }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="fa-solid fa-box-open" style="font-size:60px; color:#ddd;"></i>
            <h3 class="mt-3" style="color:#999;">No orders yet!</h3>
            <a href="{{ url('/') }}" class="theme-btn mt-3">Start Shopping <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
        @endif

    </div>
</section>

@endsection