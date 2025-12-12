<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'image' => 'nullable|url', // For external URLs
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // For uploads
            'stock' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'features' => 'nullable|array',
            'features.*' => 'string'
        ]);

        $validated['features'] = $request->input('features', []);

        // Handle image upload
        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('products', 'public');
            $validated['image'] = Storage::url($path);
        } else if ($request->filled('image')) {
            // Use external URL
            $validated['image'] = $request->image;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'image' => 'nullable|url', // For external URLs
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // For uploads
            'stock' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'features' => 'nullable|array',
            'features.*' => 'string'
        ]);

        $validated['features'] = $request->input('features', []);

        // Handle image upload
        if ($request->hasFile('image_upload')) {
            // Delete old image if exists
            if ($product->image && strpos($product->image, 'storage/') !== false) {
                $oldImage = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldImage);
            }
            
            $path = $request->file('image_upload')->store('products', 'public');
            $validated['image'] = Storage::url($path);
        } else if ($request->filled('image')) {
            // Delete old image if exists and new one is external URL
            if ($product->image && strpos($product->image, 'storage/') !== false && $product->image != $request->image) {
                $oldImage = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldImage);
            }
            $validated['image'] = $request->image;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image if it's a local file
        if ($product->image && strpos($product->image, 'storage/') !== false) {
            $oldImage = str_replace('/storage/', '', $product->image);
            Storage::disk('public')->delete($oldImage);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }
}