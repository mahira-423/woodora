<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        $categories = Category::with('parent')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('categories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|url', // For external URLs
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // If handling image uploads:
        // if ($request->hasFile('image')) {
        //     $path = $request->file('image')->store('categories', 'public');
        //     $validated['image'] = Storage::url($path);
        // }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        $categories = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|url', // For external URLs
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // If handling image uploads:
        // if ($request->hasFile('image')) {
        //     // Delete old image if exists
        //     if ($category->image && strpos($category->image, 'storage/') !== false) {
        //         $oldImage = str_replace('/storage/', '', $category->image);
        //         Storage::disk('public')->delete($oldImage);
        //     }
        //     
        //     $path = $request->file('image')->store('categories', 'public');
        //     $validated['image'] = Storage::url($path);
        // }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category with existing products.');
        }

        // Delete image if it's a local file
        if ($category->image && strpos($category->image, 'storage/') !== false) {
            $oldImage = str_replace('/storage/', '', $category->image);
            Storage::disk('public')->delete($oldImage);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Toggle category status.
     */
    public function toggleStatus(Category $category)
    {
        $category->update([
            'is_active' => !$category->is_active
        ]);

        return back()->with('success', 'Category status updated successfully.');
    }
}