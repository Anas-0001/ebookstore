<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Book;
use App\Models\Contact;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $categories = Category::with('books')->where('is_active', 1)->get();
        $books = Book::with('category')->get();
        return view('frontend.home', compact('categories', 'books'));
    }

    public function home2()
    {
        $categories = Category::with('books')->where('is_active', 1)->get();
        $books = Book::with('category')->get();
        return view('frontend.home2', compact('categories', 'books'));
    }

    public function bookDetail($id)
    {
        $book = Book::with('category')->findOrFail($id);
        $relatedBooks = Book::where('category_id', $book->category_id)
                            ->where('id', '!=', $id)
                            ->take(5)->get();
        return view('frontend.book-detail', compact('book', 'relatedBooks'));
    }

    public function shop(Request $request)
    {
        $categories = Category::where('is_active', 1)->get();
        $query = Book::with('category');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('format')) {
            $query->where('format', $request->format);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('sort')) {
            match($request->sort) {
                'price_low'  => $query->orderBy('price', 'asc'),
                'price_high' => $query->orderBy('price', 'desc'),
                'latest'     => $query->orderBy('created_at', 'desc'),
                default      => $query->orderBy('id', 'desc'),
            };
        } else {
            $query->orderBy('id', 'desc');
        }

        $books = $query->paginate(12)->withQueryString();
        return view('frontend.shop', compact('books', 'categories'));
    }

    // Contact page show
    public function contact()
    {
        return view('frontend.contact');
    }

    // Contact form submit — DB mein save karo
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->route('contact')->with('success', 'Your message has been sent successfully! We will get back to you soon. 😊');
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function author()
    {
        return view('frontend.author-profile');
    }

    public function faq()
    {
        return view('frontend.faq');
    }
}