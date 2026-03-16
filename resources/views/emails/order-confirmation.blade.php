<x-mail::message>
# 🎉 Order Confirmed!

Dear **{{ $order->user->name }}**,

Thank you for your order! Your order has been placed successfully.

---

## Order Details

**Order ID:** #{{ $order->id }}
**Date:** {{ $order->created_at->format('d M Y, h:i A') }}
**Payment Method:** {{ $order->payment_method }}
**Payment Status:** {{ $order->payment_status }}
**Order Status:** {{ $order->status }}

---

## Items Ordered

<x-mail::table>
| Book | Format | Qty | Price |
|:-----|:-------|:----|------:|
@foreach($order->items as $item)
| {{ $item->book->title ?? 'N/A' }} | {{ $item->book->format ?? '-' }} | {{ $item->quantity }} | ${{ number_format($item->price, 2) }} |
@endforeach
</x-mail::table>

---

**Total Amount: ${{ number_format($order->total_price, 2) }}**

@if($order->payment_status == 'Paid')
<x-mail::button :url="url('/my-orders')" color="success">
Download Your PDF Books
</x-mail::button>
@else
<x-mail::button :url="url('/my-orders')" color="primary">
View My Orders
</x-mail::button>
@endif

---

If you have any questions, feel free to contact us.

Thanks,
**Bookle Store Team** 📚
**Anas Sheikh** 
*Founder & Owner - Bookle Store* 🌟
</x-mail::message>