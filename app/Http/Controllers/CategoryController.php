<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Show All Categories
    public function index()
    {
        $categories = Category::all();
        return view('dashboard.category.index', compact('categories'));
    }

    // Show Create Form
    public function create()
    {
        return view('dashboard.category.create');
    }

    // Store Category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);
    
        $data = $request->only(['name', 'description', 'is_active']);
    
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }
    
        Category::create($data);
    
        return redirect()->route('category.index')->with('success', 'Category Added Successfully');
    }

    // Edit Page
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('dashboard.category.edit', compact('category'));
    }

    // Update Category
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('category.index')->with('success', 'Category Updated Successfully');
    }

    // Delete Category
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Check karo koi book hai is category mein
        if ($category->books()->count() > 0) {
            return redirect()->route('category.index')
                   ->with('error', 'This category cannot be deleted! Please remove or reassign its books first.');
        }

        $category->delete();

        return redirect()->route('category.index')->with('success', 'Category Deleted Successfully');
    }
}