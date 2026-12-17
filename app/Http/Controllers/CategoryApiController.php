<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryApiController extends Controller
{
    public function getAll(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Category::query()
                ->with('user:id,name')
                ->withCount('products')
                ->orderBy('catetitle')
                ->get(),
        ]);
    }

    public function getById(int $id): JsonResponse
    {
        $category = Category::query()
            ->with(['user:id,name', 'products'])
            ->withCount('products')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'catetitle' => ['required', 'string', 'max:255'],
        ]);

        $category = Category::create($validated);
        $category->load('user:id,name');

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $validated = $request->validate([
            'catetitle' => ['required', 'string', 'max:255'],
        ]);

        $category->update($validated);
        $category->load('user:id,name');

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This category cannot be deleted while it has products.',
            ], 409);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }
}
