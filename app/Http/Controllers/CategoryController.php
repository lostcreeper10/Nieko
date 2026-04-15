<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function store(Request $request)
    {
        $allowedColors = [
            'red','darkred','lightred','crimson','firebrick','maroon','coral','tomato','salmon','pink',
            'blue','darkblue','lightblue','skyblue','navy','royalblue','steelblue','cyan','turquoise',
            'green','darkgreen','lightgreen','lime','forestgreen','seagreen','olive','mint',
            'yellow','gold','lightyellow','khaki','amber',
            'orange','darkorange','orangered','peach',
            'purple','violet','indigo','lavender','plum',
            'black','white','gray','darkgray','lightgray','silver',
        ];

        $request->validate([
            'cat_name' => 'required|string|max:250|unique:categories,cat_name',
            'cat_color' => 'required|in:' . implode(',', $allowedColors),
        ]);

        Category::create([
            'cat_name'  => $request->cat_name,
            'cat_color' => $request->cat_color,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    // ✅ THIS WAS MISSING (IMPORTANT FIX)
    public function update(Request $request, Category $category)
    {
        $allowedColors = [
            'red','darkred','lightred','crimson','firebrick','maroon','coral','tomato','salmon','pink',
            'blue','darkblue','lightblue','skyblue','navy','royalblue','steelblue','cyan','turquoise',
            'green','darkgreen','lightgreen','lime','forestgreen','seagreen','olive','mint',
            'yellow','gold','lightyellow','khaki','amber',
            'orange','darkorange','orangered','peach',
            'purple','violet','indigo','lavender','plum',
            'black','white','gray','darkgray','lightgray','silver',
        ];

        $request->validate([
            'cat_name' => 'required|string|max:250',
            'cat_color' => 'required|in:' . implode(',', $allowedColors),
        ]);

        $category->update([
            'cat_name'  => $request->cat_name,
            'cat_color' => $request->cat_color,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}