<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookSlideController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/about/index', [AboutController::class, 'index']);
Route::get('/about/create', [AboutController::class, 'create']);

Route::redirect('/', '/book');
Route::get('/charity', [HomeController::class, 'index'])->name('home');
Route::get('/donate', [HomeController::class, 'donate']);

Route::get('/news', [HomeController::class, 'news']);

Route::get('/dashboard', [DashBoardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/slides', [BookSlideController::class, 'index'])->name('slides.index');
Route::post('/dashboard/slides', [BookSlideController::class, 'store'])->name('slides.store');
Route::put('/dashboard/slides/{slide}', [BookSlideController::class, 'update'])->name('slides.update');
Route::delete('/dashboard/slides/{slide}', [BookSlideController::class, 'destroy'])->name('slides.destroy');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
Route::get('/category/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::put('/category/{category}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/products', [ProductController::class, 'store'])->name('product.store');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('product.show');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

Route::get('/users', [UserController::class, 'index'])->name('users');
Route::post('/users', [UserController::class, 'store'])->name('users.store');

Route::get('/book', [BookController::class, 'home'])->name('book');
Route::get('/book/product/{product}', [BookController::class, 'show'])->name('book.product.show');
Route::post('/book/cart/{product}', [BookController::class, 'addToCart'])->name('book.cart.add');

Route::get('/lesson1', function () {
    $data = [
        'title' => 'My Coding',
        'isLogin' => false,
    ];

    return view('lesson1', $data);
});
Route::get('/loop', function () {
    $data = [
        ['title' => 'Oppo', 'price' => 12],
        ['title' => 'Data', 'price' => 42],
        ['title' => 'Dell', 'price' => 1771],
        ['title' => 'Apple', 'price' => 13],
    ];

    return view('loop', ['data' => $data]);
});
Route::get('/fruits', function () {
    $data = [
        ['item' => 'Apple', 'qty' => 30, 'price' => 3.80, 'discount' => 0.10],
        ['item' => 'Banana', 'qty' => 35, 'price' => 2.29, 'discount' => 0.25],
        ['item' => 'Mango', 'qty' => 20, 'price' => 1.75, 'discount' => 0.30],
    ];

    // Calculate totals
    foreach ($data as &$row) {
        $subtotal = $row['qty'] * $row['price'];
        $row['total'] = $subtotal - ($subtotal * $row['discount']);
    }

    return view('fruits', ['data' => $data]);
});
