@extends('layouts.dashlayout')
@section('title', 'Order Detail')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Order #{{ $order->id }} Details</h6>
                    <a href="{{ route('order.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success mx-4 mt-3">{{ session('success') }}</div>
                @endif

                <div class="card-body">
                    <!-- Customer Info -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary text-xs font-weight-bolder">Customer Info</h6>
                        <p class="mb-1"><strong>Name:</strong> {{ $order->user->name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $order->user->email }}</p>
                        <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('d M, Y h:i A') }}</p>
                        <p class="mb-1"><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
                    </div>

                    <!-- Order Items -->
                    <h6 class="text-uppercase text-secondary text-xs font-weight-bolder">Order Items</h6>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Book</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Price</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Qty</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $item->book->title ?? 'N/A' }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $item->book->author ?? '' }}</p>
                                    </td>
                                    <td><p class="text-xs mb-0">${{ number_format($item->price, 2) }}</p></td>
                                    <td><p class="text-xs mb-0">{{ $item->quantity }}</p></td>
                                    <td><p class="text-xs font-weight-bold mb-0">${{ number_format($item->price * $item->quantity, 2) }}</p></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>${{ number_format($order->total_price, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Update Order Status</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('order.status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Order Status</label>
                            <select name="status" class="form-select">
                                @foreach(['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $status)
                                    <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Update Status</button>
                    </form>

                    <hr>

                    <div class="mt-3">
                        <p class="mb-1"><strong>Current Status:</strong>
                            <span class="badge bg-warning">{{ $order->status }}</span>
                        </p>
                        <p class="mb-1"><strong>Payment:</strong>
                            <span class="badge bg-{{ $order->payment_status == 'Paid' ? 'success' : 'warning' }}">
                                {{ $order->payment_status }}
                            </span>
                        </p>
                        <p class="mb-1"><strong>Total:</strong> ${{ number_format($order->total_price, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection