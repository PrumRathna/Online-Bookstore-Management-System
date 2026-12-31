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
    public function index(Request $request)
    {
        if (! Schema::hasTable('producttbl')) {
            abort(500, 'The producttbl table is missing. Run the database setup before opening the products page.');
        }

        $searchQuery = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $selectedCategoryId = $request->integer('category') ?: null;
        $selectedStock = (string) $request->query('stock', '');
        if (! in_array($selectedStock, ['in', 'low', 'out'], true)) {
            $selectedStock = '';
        }

        $categories = Schema::hasTable('categorytbl')
            ? Category::orderBy('catetitle')->get()
            : collect();

        $totalCount = Product::count();
        $lowStockCount = Product::where('qty', '<=', 5)->count();
        $outOfStockCount = Product::where('qty', '<=', 0)->count();

        $productsQuery = Product::with('category');
        if ($searchQuery !== '') {
            $like = '%'.$searchQuery.'%';
            $productsQuery->where(function ($query) use ($like) {
                $query->where('proname', 'like', $like)
                    ->orWhere('author', 'like', $like)
                    ->orWhere('isbn', 'like', $like)
                    ->orWhereHas('category', function ($catQuery) use ($like) {
                        $catQuery->where('catetitle', 'like', $like);
                    });
            });
        }

        if ($selectedCategoryId !== null && $categories->contains('cateid', $selectedCategoryId)) {
            $productsQuery->where('cateid', $selectedCategoryId);
        } else {
            $selectedCategoryId = null;
        }

        if ($selectedStock === 'out') {
            $productsQuery->where('qty', '<=', 0);
        } elseif ($selectedStock === 'low') {
            $productsQuery->where('qty', '<=', 5);
        } elseif ($selectedStock === 'in') {
            $productsQuery->where('qty', '>', 0);
        }

        $products = $productsQuery->orderByDesc('proid')->paginate(10)->withQueryString();

        return view('Products.products', compact(
            'products',
            'categories',
            'searchQuery',
            'selectedCategoryId',
            'selectedStock',
            'totalCount',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'delta' => ['nullable', 'integer', 'between:-1000,1000'],
            'qty' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $newQty = $request->filled('qty')
            ? (int) $validated['qty']
            : max(0, (int) $product->qty + (int) ($validated['delta'] ?? 0));

        $product->update(['qty' => $newQty]);

        return back()->with('success', "Stock for \"{$product->proname}\" updated to {$newQty}.");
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
