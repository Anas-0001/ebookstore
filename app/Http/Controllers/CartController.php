<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Cart show karo
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }

    // Cart mein add karo
    public function add(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'title'    => $book->title,
                'price'    => $book->price,
                'cover'    => $book->cover_image,
                'quantity' => 1,
                'format'   => $book->format, // ✅ format save ho raha hai
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Book added to cart!');
    }

    // Cart se remove karo
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        $cartTotal = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return response()->json([
            'cartTotal' => number_format($cartTotal, 2)
        ]);
    }

    // Quantity update karo
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        $cart[$id]['quantity'] = $request->quantity;

        session()->put('cart', $cart);

        $itemSubtotal = $cart[$id]['price'] * $cart[$id]['quantity'];

        $cartTotal = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return response()->json([
            'itemSubtotal' => number_format($itemSubtotal, 2),
            'cartTotal'    => number_format($cartTotal, 2)
        ]);
    }
}