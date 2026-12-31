<?php

namespace App\Http\Controllers;

use App\Models\BookSlide;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function home(Request $request)
    {
        $searchQuery = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $selectedCategoryId = $request->integer('category') ?: null;
        $inStockOnly = $request->boolean('in_stock');
        $selectedSort = (string) $request->query('sort', 'newest');
        if (! in_array($selectedSort, ['newest', 'price_asc', 'price_desc', 'title'], true)) {
            $selectedSort = 'newest';
        }

        $categories = Category::withCount('products')
            ->orderBy('catetitle')
            ->get();

        $totalBooksCount = Product::count();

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

        if ($inStockOnly) {
            $productsQuery->where('qty', '>', 0);
        }

        match ($selectedSort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc')->orderByDesc('proid'),
            'price_desc' => $productsQuery->orderBy('price', 'desc')->orderByDesc('proid'),
            'title' => $productsQuery->orderBy('proname', 'asc'),
            default => $productsQuery->orderByDesc('proid'),
        };

        $products = $productsQuery->get();
        $slides = BookSlide::orderBy('sort_order')->orderBy('id')->get();
        $cartItems = $this->cartItems(session('book_cart', []));
        $cartCount = array_sum(array_column($cartItems, 'quantity'));
        $cartTotal = array_sum(array_map(
            fn ($item) => $item['price'] * $item['quantity'],
            $cartItems
        ));

        return view('book.index', compact(
            'categories',
            'products',
            'slides',
            'cartItems',
            'cartCount',
            'cartTotal',
            'searchQuery',
            'selectedCategoryId',
            'selectedSort',
            'inStockOnly',
            'totalBooksCount'
        ));
    }

    public function addToCart(Request $request, Product $product): JsonResponse
    {
        if ($product->qty <= 0) {
            return response()->json(['message' => 'This book is out of stock.'], 422);
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);
        $requestedQuantity = (int) ($validated['quantity'] ?? 1);

        $cart = $request->session()->get('book_cart', []);
        $currentQuantity = (int) ($cart[$product->proid] ?? 0);

        if ($currentQuantity + $requestedQuantity > $product->qty) {
            return response()->json([
                'message' => 'You cannot add more copies than are currently in stock.',
            ], 422);
        }

        $cart[$product->proid] = $currentQuantity + $requestedQuantity;
        $request->session()->put('book_cart', $cart);

        return response()->json($this->cartPayload(
            $cart,
            $product->proname.' added to your cart.',
            [
                'addedQuantity' => $cart[$product->proid],
                'stock' => (int) $product->qty,
            ]
        ));
    }

    public function removeFromCart(Request $request, Product $product): JsonResponse
    {
        $cart = $request->session()->get('book_cart', []);
        unset($cart[$product->proid]);
        $request->session()->put('book_cart', $cart);

        return response()->json($this->cartPayload(
            $cart,
            $product->proname.' removed from your cart.'
        ));
    }

    public function clearCart(Request $request): JsonResponse
    {
        $request->session()->forget('book_cart');

        return response()->json($this->cartPayload([], 'Your cart has been cleared.'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        $images = collect(['img1', 'img2', 'img3', 'img4'])
            ->map(fn ($field) => $product->{$field})
            ->filter()
            ->map(fn ($path) => asset($path))
            ->values();

        if ($images->isEmpty()) {
            $images->push(asset('assets/book/images/demos/demo-11/products/product-1.jpg'));
        }

        $relatedBooks = Product::with('category')
            ->where('proid', '!=', $product->proid)
            ->when($product->cateid, fn ($query) => $query->where('cateid', $product->cateid))
            ->orderByDesc('proid')
            ->limit(4)
            ->get();

        $cartItems = $this->cartItems(session('book_cart', []));
        $cartCount = array_sum(array_column($cartItems, 'quantity'));
        $cartTotal = array_sum(array_map(
            fn ($item) => $item['price'] * $item['quantity'],
            $cartItems
        ));

        return view('book.show', compact(
            'product',
            'images',
            'relatedBooks',
            'cartCount',
            'cartTotal'
        ));
    }

    private function cartPayload(array $cart, string $message, array $extra = []): array
    {
        $items = $this->cartItems($cart);

        return array_merge([
            'items' => $items,
            'count' => array_sum(array_column($items, 'quantity')),
            'total' => array_sum(array_map(
                fn ($item) => $item['price'] * $item['quantity'],
                $items
            )),
            'message' => $message,
        ], $extra);
    }

    private function cartItems(array $cart): array
    {
        if (empty($cart)) {
            return [];
        }

        $products = Product::whereIn('proid', array_keys($cart))
            ->get()
            ->keyBy('proid');

        return collect($cart)
            ->map(function ($quantity, $productId) use ($products) {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                return [
                    'id' => $product->proid,
                    'name' => $product->proname,
                    'price' => (float) $product->price,
                    'quantity' => (int) $quantity,
                    'image' => $product->img1
                        ? asset($product->img1)
                        : asset('assets/book/images/demos/demo-11/products/product-1.jpg'),
                    'url' => route('book.product.show', $product),
                    'removeUrl' => route('book.cart.remove', $product),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
