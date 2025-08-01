<?php

use Illuminate\Support\Facades\Route;




// Public routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

// Protected routes (require login)
Route::middleware(['auth'])->group(function () {
    Route::get('/produk', [App\Http\Controllers\ProductPageController::class, 'index'])->name('produk');
    Route::get('/kustomisasi', [App\Http\Controllers\CustomizationController::class, 'index'])->name('kustomisasi');
    Route::post('/kustomisasi/save', [App\Http\Controllers\CustomizationController::class, 'saveDesign'])->name('kustomisasi.save');
    Route::get('/kustomisasi/get-design', [App\Http\Controllers\CustomizationController::class, 'getDesign'])->name('kustomisasi.get-design');
    Route::get('/kustomisasi/templates', [App\Http\Controllers\CustomizationController::class, 'getTemplates'])->name('kustomisasi.templates');

    // Cart routes
    Route::post('/cart', [App\Http\Controllers\CartController::class, 'store'])->name('cart.store');
    Route::get('/keranjang', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout routes
    Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');

    // Other protected routes
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::get('/order', function () {
        return view('order');
    })->name('order');

    Route::get('/keranjang', function () {
        return view('keranjang');
    })->name('keranjang');

    Route::get('/pengiriman', function () {
        return view('pengiriman');
    })->name('pengiriman');

    Route::get('/pembayaran', function () {
        return view('pembayaran');
    })->name('pembayaran');

    Route::get('/konfirmasi', function () {
        return view('konfirmasi');
    })->name('konfirmasi');

    Route::get('/formulir', function () {
        return view('formulir');
    })->name('formulir');
});

Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');


//admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/produk', function () {
    return view('admin.produk');
});

Route::get('/admin/produk-tambah', function () {
    return view('admin.produk-tambah');
});

// Admin routes (dengan middleware admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    // Dashboard admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Routes admin lainnya
    Route::get('/produk', function () {
        return view('admin.produk');
    });

    Route::get('/pesanan', function () {
        return view('admin.pesanan');
    });

    Route::get('/pengguna', function () {
        return view('admin.pengguna');
    });

    Route::get('/laporan', function () {
        return view('admin.laporan');
    });

    Route::get('/pengaturan', function () {
        return view('admin.pengaturan');
    });
});

Route::get('/admin/pesanan', function () {
    return view('admin.pesanan');
});

Route::get('/admin/pengguna', function () {
    return view('admin.pengguna');
});

Route::get('/admin/laporan', function () {
    return view('admin.laporan');
});

Route::get('/admin/pengaturan', function () {
    return view('admin.pengaturan');
});
