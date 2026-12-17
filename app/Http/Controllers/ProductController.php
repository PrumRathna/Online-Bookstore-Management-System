<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (! Schema::hasTable('producttbl')) {
            abort(500, 'The producttbl table is missing. Run the database setup before opening the products page.');
        }

        $products = Product::with('category')->paginate(10);
        $categories = Schema::hasTable('categorytbl')
            ? Category::orderBy('catetitle')->get()
            : collect();

        return view('Products.products', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('products');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cateid' => ['required', 'integer', 'exists:categorytbl,cateid'],
            'proname' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:10000'],
            'qty' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'img1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'img2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'img3' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'img4' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $directory = public_path('assets/products');
        File::ensureDirectoryExists($directory);

        $productData = [
            'cateid' => $validated['cateid'],
            'proname' => $validated['proname'],
            'author' => $validated['author'] ?? null,
            'isbn' => $validated['isbn'] ?? null,
            'description' => $validated['description'] ?? null,
            'qty' => $validated['qty'],
            'price' => $validated['price'],
        ];
        $uploadedPaths = [];

        try {
            foreach (['img1', 'img2', 'img3', 'img4'] as $imageField) {
                if (! $request->hasFile($imageField)) {
                    $productData[$imageField] = null;

                    continue;
                }

                $file = $request->file($imageField);
                $filename = Str::uuid().'.'.$file->extension();
                $file->move($directory, $filename);
                $relativePath = 'assets/products/'.$filename;
                $uploadedPaths[] = public_path($relativePath);
                $productData[$imageField] = $relativePath;
            }

            DB::transaction(fn () => Product::create($productData));
        } catch (\Throwable $exception) {
            File::delete($uploadedPaths);
            throw $exception;
        }

        return redirect()->route('products')->with('success', 'Product saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category');

        return view('Products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('catetitle')->get();

        return view('Products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validateWithBag('editProduct', [
            'cateid' => ['required', 'integer', 'exists:categorytbl,cateid'],
            'proname' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:10000'],
            'qty' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'img1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'img2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'img3' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'img4' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $directory = public_path('assets/products');
        File::ensureDirectoryExists($directory);

        $productData = [
            'cateid' => $validated['cateid'],
            'proname' => $validated['proname'],
            'author' => $validated['author'] ?? null,
            'isbn' => $validated['isbn'] ?? null,
            'description' => $validated['description'] ?? null,
            'qty' => $validated['qty'],
            'price' => $validated['price'],
        ];
        $uploadedPaths = [];
        $replacedPaths = [];

        try {
            foreach (['img1', 'img2', 'img3', 'img4'] as $imageField) {
                if (! $request->hasFile($imageField)) {
                    continue;
                }

                $file = $request->file($imageField);
                $filename = Str::uuid().'.'.$file->extension();
                $file->move($directory, $filename);
                $relativePath = 'assets/products/'.$filename;
                $uploadedPaths[] = public_path($relativePath);
                $productData[$imageField] = $relativePath;

                if ($product->{$imageField}) {
                    $replacedPaths[] = $product->{$imageField};
                }
            }

            DB::transaction(fn () => $product->update($productData));
        } catch (\Throwable $exception) {
            File::delete($uploadedPaths);
            throw $exception;
        }

        $replacedPaths = collect($replacedPaths)
            ->filter(fn ($path) => Str::startsWith($path, 'assets/products/'))
            ->map(fn ($path) => public_path('assets/products/'.basename($path)))
            ->all();
        File::delete($replacedPaths);

        return redirect()->route('products')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $imagePaths = collect(['img1', 'img2', 'img3', 'img4'])
            ->map(fn ($field) => $product->{$field})
            ->filter()
            ->filter(fn ($path) => Str::startsWith($path, 'assets/products/'))
            ->map(fn ($path) => public_path('assets/products/'.basename($path)))
            ->all();

        $product->delete();
        File::delete($imagePaths);

        return redirect()->route('products')->with('success', 'Product deleted successfully.');
    }
}
