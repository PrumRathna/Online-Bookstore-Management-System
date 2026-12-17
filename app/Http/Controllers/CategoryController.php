<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tbl = Category::withCount('products')->orderBy('catetitle')->get();

        return view('category.category', compact('tbl'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'catetitle' => ['required', 'string', 'max:255'],
        ]);

        Category::create($validated);

        return redirect()->route('category')->with('success', 'Category added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->load(['products' => fn ($query) => $query->with('category')->orderByDesc('proid')]);

        return view('category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return redirect()->route('category');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validateWithBag('editCategory', [
            'catetitle' => ['required', 'string', 'max:255'],
        ]);

        $category->update($validated);

        return redirect()->route('category')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('category')
                ->with('error', 'This category cannot be deleted while it has products. Reassign or delete those products first.');
        }

        $category->delete();

        return redirect()->route('category')->with('success', 'Category deleted successfully.');
    }
}
