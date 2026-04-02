<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// Trang chủ welcome
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Xác thực và phân quyền - Route đăng ký và đăng nhập người dùng
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Route dành cho admin (sử dụng middleware để kiểm tra quyền)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    // Đặt tiền tố 'admin' cho tất cả các route của products
    Route::resource('/admin/products', ProductController::class, ['as' => 'admin']);
    // Đặt tiền tố 'admin' cho tất cả các route của categories
    Route::resource('/admin/categories', CategoryController::class, ['as' => 'admin']);

    // Đơn hàng & trạng thái đơn hàng
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/admin/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update_status');

    // Mã giảm giá / users / tài khoản
    Route::resource('/admin/coupons', \App\Http\Controllers\AdminCouponController::class, ['as' => 'admin']);
    Route::resource('/admin/users', \App\Http\Controllers\AdminUserController::class, ['as' => 'admin'])->only(['index', 'edit', 'update']);
    Route::get('/admin/account', [\App\Http\Controllers\AdminAccountController::class, 'edit'])->name('admin.account.edit');
    Route::put('/admin/account', [\App\Http\Controllers\AdminAccountController::class, 'update'])->name('admin.account.update');
});

// Serve product images from storage (with cache; mime by extension to avoid 500 on .webp/Windows)
Route::get('/images/products/{filename}', function (string $filename) {
    $path = 'products/' . $filename;
    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $mimeMap = ['webp' => 'image/webp', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'];
    $mime = $mimeMap[$ext] ?? 'application/octet-stream';
    $file = Storage::disk('public')->get($path);
    return response($file, 200)
        ->header('Content-Type', $mime)
        ->header('Cache-Control', 'public, max-age=31536000');
})->where('filename', '[a-zA-Z0-9._-]+')->name('storage.products.image');

// Route cho người dùng bình thường (đã đăng nhập)
Route::middleware(['auth'])->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show_normal'])->name('products.show');
    Route::get('/categories', [CategoryController::class, 'index'])->name('user.categories.index');
});

// Route cho giỏ hàng và lịch sử đơn chỉ cho user đã xác thực email
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('user.cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('user.cart.add');
    Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])->name('user.cart.update');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('user.cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('user.cart.checkout');

    // MoMo payment
    Route::get('/payment/momo/callback', [CartController::class, 'momoCallback'])->name('user.payment.momo.callback');
    Route::post('/payment/momo/ipn', [CartController::class, 'momoIpn'])->name('user.payment.momo.ipn');
    Route::get('/orders/{order}/pay/momo', [CartController::class, 'payAgainMomo'])->name('user.orders.momo.pay');

    Route::get('/orders', [OrderController::class, 'index'])->name('user.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('user.orders.show');
});

// Hiển thị thông báo yêu cầu xác thực email
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');


// Xử lý khi user bấm vào link xác thực trong email
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill(); // Xác thực email thành công

    return redirect()->route('welcome'); // Chuyển hướng về trang chủ sau khi xác thực
})->middleware(['auth', 'signed'])->name('verification.verify');


// Gửi lại email xác thực
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');