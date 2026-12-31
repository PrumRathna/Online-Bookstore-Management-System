<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookSlideController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ResetPasswordLinkController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/book');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');

    Route::get('/register', [RegistrationController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    Route::get('/forgot-password', [ResetPasswordLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ResetPasswordLinkController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', [DashBoardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/slides', [BookSlideController::class, 'index'])->name('slides.index');
    Route::post('/dashboard/slides', [BookSlideController::class, 'store'])->name('slides.store');
    Route::put('/dashboard/slides/{slide}', [BookSlideController::class, 'update'])->name('slides.update');
    Route::delete('/dashboard/slides/{slide}', [BookSlideController::class, 'destroy'])->name('slides.destroy');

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
    Route::patch('/products/{product}/stock', [ProductController::class, 'updateStock'])->name('product.stock.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

Route::get('/book', [BookController::class, 'home'])->name('book');
Route::get('/book/product/{product}', [BookController::class, 'show'])->name('book.product.show');
Route::middleware('throttle:30,1')->group(function () {
    Route::post('/book/cart/{product}', [BookController::class, 'addToCart'])->name('book.cart.add');
    Route::delete('/book/cart/{product}', [BookController::class, 'removeFromCart'])->name('book.cart.remove');
    Route::delete('/book/cart', [BookController::class, 'clearCart'])->name('book.cart.clear');
});

if (app()->environment(['local', 'testing'])) {
    Route::get('/about/index', [AboutController::class, 'index']);
    Route::get('/about/create', [AboutController::class, 'create']);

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

        foreach ($data as &$row) {
            $subtotal = $row['qty'] * $row['price'];
            $row['total'] = $subtotal - ($subtotal * $row['discount']);
        }

        return view('fruits', ['data' => $data]);
    });
}
