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
        $imagePathRules = ['nullable', 'string', 'max:255', 'regex:/^assets\/products\/[A-Za-z0-9._-]+$/', $this->safeProductImageRule()];

        $validated = $request->validate([
            'cateid' => ['required', 'integer', 'exists:categorytbl,cateid'],
            'proname' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:10000'],
            'qty' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'img1' => $imagePathRules,
            'img2' => $imagePathRules,
            'img3' => $imagePathRules,
            'img4' => $imagePathRules,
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
        $imagePathRules = ['sometimes', 'nullable', 'string', 'max:255', 'regex:/^assets\/products\/[A-Za-z0-9._-]+$/', $this->safeProductImageRule()];

        $validated = $request->validate([
            'cateid' => ['required', 'integer', 'exists:categorytbl,cateid'],
            'proname' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:10000'],
            'qty' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'img1' => $imagePathRules,
            'img2' => $imagePathRules,
            'img3' => $imagePathRules,
            'img4' => $imagePathRules,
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

    private function safeProductImageRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            if (str_contains((string) $value, '..')) {
                $fail('The image path must not contain directory traversal segments.');
            }
        };
    }
}
