<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\BookSlide;
use App\Models\Product;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function home()
    {
        $categories = Category::withCount('products')
            ->orderBy('catetitle')
            ->get();
        $products = Product::with('category')
            ->orderByDesc('proid')
            ->get();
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
            'cartTotal'
        ));
    }

    public function addToCart(Request $request, Product $product)
    {
        if ($product->qty <= 0) {
            return response()->json(['message' => 'This book is out of stock.'], 422);
        }

        $cart = $request->session()->get('book_cart', []);
        $currentQuantity = (int) ($cart[$product->proid] ?? 0);

        if ($currentQuantity >= $product->qty) {
            return response()->json([
                'message' => 'You cannot add more copies than are currently in stock.',
            ], 422);
        }

        $cart[$product->proid] = $currentQuantity + 1;
        $request->session()->put('book_cart', $cart);

        $items = $this->cartItems($cart);

        return response()->json([
            'items' => $items,
            'count' => array_sum(array_column($items, 'quantity')),
            'total' => array_sum(array_map(
                fn ($item) => $item['price'] * $item['quantity'],
                $items
            )),
            'addedQuantity' => $cart[$product->proid],
            'stock' => (int) $product->qty,
            'message' => $product->proname.' added to your cart.',
        ]);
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

        return view('book.show', compact('product', 'images'));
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

                if (!$product) {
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
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
