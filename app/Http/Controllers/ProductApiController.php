<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function get(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Product::query()
                ->with('category:cateid,catetitle')
                ->latest('created_at')
                ->get(),
        ], 200, [], JSON_PRETTY_PRINT);
    }

    public function getById(int $id): JsonResponse
    {
        $product = Product::query()
            ->with('category:cateid,catetitle')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cateid' => ['required', 'integer', 'exists:categorytbl,cateid'],
            'proname' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:10000'],
            'qty' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'img1' => ['nullable', 'string', 'max:255'],
            'img2' => ['nullable', 'string', 'max:255'],
            'img3' => ['nullable', 'string', 'max:255'],
            'img4' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::create($validated);
        $product->load('category:cateid,catetitle');

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'cateid' => ['required', 'integer', 'exists:categorytbl,cateid'],
            'proname' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:10000'],
            'qty' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'img1' => ['sometimes', 'nullable', 'string', 'max:255'],
            'img2' => ['sometimes', 'nullable', 'string', 'max:255'],
            'img3' => ['sometimes', 'nullable', 'string', 'max:255'],
            'img4' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $product->update($validated);
        $product->load('category:cateid,catetitle');

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'data' => $product,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }
}
