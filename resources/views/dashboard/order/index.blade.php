@extends('layouts.dashlayout')
@section('title', 'Orders')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>All Orders</h6>
                </div>

                @if(session('success'))
                    <div class="alert alert-success mx-4">{{ session('success') }}</div>
                @endif

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Customer</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Items</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Payment</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td class="ps-4">{{ $order->id }}</td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $order->user->name }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $order->user->email }}</p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $order->items->count() }} item(s)</p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">${{ number_format($order->total_price, 2) }}</p>
                                    </td>

                                    {{-- Order Status --}}
                                    <td>
                                        @php
                                            $statusColor = match($order->status) {
                                                'Pending'    => '#f39c12',
                                                'Processing' => '#3498db',
                                                'Shipped'    => '#9b59b6',
                                                'Delivered'  => '#27ae60',
                                                'Cancelled'  => '#e74c3c',
                                                default      => '#95a5a6'
                                            };
                                        @endphp
                                        <span style="background:{{ $statusColor }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600; white-space:nowrap;">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    {{-- Payment Status --}}
                                    <td>
                                        @php
                                            $payColor = match($order->payment_status) {
                                                'Paid'     => '#27ae60',
                                                'Pending'  => '#f39c12',
                                                'Failed'   => '#e74c3c',
                                                'Refunded' => '#3498db',
                                                default    => '#95a5a6'
                                            };
                                        @endphp
                                        <span style="background:{{ $payColor }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600; white-space:nowrap;">
                                            {{ $order->payment_status }}
                                        </span>
                                    </td>

                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $order->created_at->format('d M, Y') }}</p>
                                    </td>
                                    <td>
                                        <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-info">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No orders found!</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection