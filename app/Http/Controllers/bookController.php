<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage; 
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class bookController extends Controller
{
    // Show All Books
    public function index()
    {
        $books = Book::get();
        return view('dashboard.book.bookindex', compact('books'));
    }

    // Show Create Form
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.book.create', compact('categories'));
    }

    // Store Book
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required',
            'author'       => 'required',
            'book_file'    => $request->format === 'PDF' ? 'required|mimes:pdf|max:10000' : 'nullable|mimes:pdf|max:10000',
            'cover_image'  => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->only(['title', 'author', 'category_id', 'description', 'price', 'format']);

        // Cover Image Upload
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        // PDF Upload
        if ($request->hasFile('book_file')) {
            $data['file_path'] = $request->file('book_file')->store('pdfs', 'public');
        }

        Book::create($data);

        return redirect()->route('book.index')->with('success', 'Book Added Successfully');
    }

    // Edit Page
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('dashboard.book.edit', compact('book', 'categories'));
    }

    // Update Book
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title'       => 'required',
            'author'      => 'required',
            'book_file'   => 'nullable|mimes:pdf|max:10000',
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->only(['title', 'author', 'category_id', 'description', 'price', 'format']);

        // Update Cover Image
        if ($request->hasFile('cover_image')) {
            Storage::delete('public/' . $book->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        // Update PDF
        if ($request->hasFile('book_file')) {
            Storage::delete('public/' . $book->file_path);
            $data['file_path'] = $request->file('book_file')->store('pdfs', 'public');
        }

        $book->update($data);

        return redirect()->route('book.index')->with('success', 'Book Updated Successfully');
    }

    // Delete Book
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('book.index')->with('success', 'Book Deleted Successfully');
    }
}