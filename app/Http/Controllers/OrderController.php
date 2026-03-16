<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use App\Mail\OrderConfirmationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    // Checkout page dikhao
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/')->with('error', 'Your cart is empty!');
        }

        return view('frontend.checkout', compact('cart'));
    }

    // User ke apne orders
    public function myOrders()
    {
        $orders = Order::with('items.book')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();
        return view('frontend.my-orders', compact('orders'));
    }

    // Order place karo
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/')->with('error', 'Your cart is empty!');
        }

        // Total calculate karo
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        // Payment method check karo
        $paymentMethod = $request->input('payment_method', 'Cash on Delivery');

        // PDF order hai toh payment Paid karo, warna Pending
        $paymentStatus = ($paymentMethod === 'Online Payment') ? 'Paid' : 'Pending';

        // Order save karo
        $order = Order::create([
            'user_id'        => auth()->id(),
            'total_price'    => $total,
            'status'         => 'Pending',
            'payment_status' => $paymentStatus,
            'payment_method' => $paymentMethod,
        ]);

        // Order items save karo
        foreach ($cart as $bookId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id'  => $bookId,
                'quantity' => $item['quantity'],
                'price'    => $item['price'],
            ]);
        }

        // Cart clear karo
        session()->forget('cart');

        // Confirmation email bhejo
        try {
            $order->load('items.book', 'user');
            Mail::to($order->user->email)->send(new OrderConfirmationMail($order));
        } catch (\Exception $e) {
            // Email fail ho toh order cancel nahi hoga
        }

        if ($paymentStatus === 'Paid') {
            return redirect()->route('my.orders')->with('success', 'Payment successful! 🎉 You can now download your PDF books below.');
        }

        return redirect('/')->with('success', 'Order placed successfully! 🎉');
    }

    // PDF download
    public function downloadPdf($orderId, $bookId)
    {
        $order = Order::where('id', $orderId)
                      ->where('user_id', auth()->id())
                      ->firstOrFail();

        if ($order->payment_status !== 'Paid') {
            return redirect()->route('my.orders')->with('error', 'Payment not completed for this order.');
        }

        $orderItem = $order->items()->where('book_id', $bookId)->firstOrFail();

        $book = Book::findOrFail($bookId);

        if (!$book->file_path || !Storage::disk('public')->exists($book->file_path)) {
            return redirect()->route('my.orders')->with('error', 'PDF file not found.');
        }

        return Storage::disk('public')->download($book->file_path, $book->title . '.pdf');
    }
}