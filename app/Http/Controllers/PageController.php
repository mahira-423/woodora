<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('is_featured', true)->take(3)->get();
        return view('pages.home', compact('featuredProducts'));
    }

    public function products(Request $request)
    {
        $categories = Category::where('is_active', true)->pluck('name')->toArray();
        array_unshift($categories, 'All Categories');

        $query = Product::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category') && $request->category != 'All Categories') {
            $query->where('category', $request->category);
        }

        // Remove pagination and get all products
        $filteredProducts = $query->orderBy('created_at', 'desc')->get();

        return view('pages.products', compact('filteredProducts', 'categories'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}