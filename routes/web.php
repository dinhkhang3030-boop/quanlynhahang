<?php

use App\Http\Controllers\Admin\MenuCategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\MonthlyReportController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Chef\KitchenController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ReservationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\DailyReservationController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use Illuminate\Support\Facades\Route;

// Tuyến mặc định: Hiển thị trang Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Phục vụ ảnh trực tiếp nếu symlink hoặc web server bị chặn
Route::get('/storage/{path}', function ($path) {
    $paths = [
        public_path('storage/' . $path),
        storage_path('app/public/' . $path),
    ];
    foreach ($paths as $file) {
        if (file_exists($file) && !is_dir($file)) {
            return response()->file($file);
        }
    }
    abort(404);
})->where('path', '.*');

// 1. NHÓM ROUTE CÔNG KHAI: Khách vãng lai và mọi người dùng đều có quyền xem
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// 2. NHÓM ROUTE QUẢN TRỊ: Bắt buộc đăng nhập ('auth') VÀ phải mang vai trò Admin
// ('role:admin')
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('products/import-json', [ProductController::class, 'importJson'])
        ->name('products.import-json');
    // Loại trừ 'index' và 'show' vì đã được đưa ra nhóm công khai
    Route::resource('products', ProductController::class)->except(['index', 'show']);
});

// 3. ROUTE CHI TIẾT SẢN PHẨM: Đặt bên dưới để tránh xung đột URL
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// Khách hàng vãng lai có thể xem thực đơn
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('menu/{product}', [MenuController::class, 'show'])->name('menu.show');
});

// Route trang thông tin điều khiển (Dashboard) của Breeze
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Nhóm quản lý hồ sơ cá nhân (Người dùng đã đăng nhập)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('menu-categories', MenuCategoryController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::post('orders/{order}/confirm-payment', [AdminOrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
        Route::post('orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');
        Route::resource('orders', AdminOrderController::class);

        // Báo cáo tháng (Thống kê bàn hoàn thành & đơn bếp nấu)
        Route::get('reports/monthly', [MonthlyReportController::class, 'index'])->name('reports.monthly');
        Route::get('reports/monthly/export', [MonthlyReportController::class, 'exportExcel'])->name('reports.monthly.export');
    });

    // Chef Routes
    Route::middleware(['role:chef'])->prefix('chef')->name('chef.')->group(function () {
        Route::get('kitchen', [KitchenController::class, 'index'])->name('kitchen.index');
        Route::patch('kitchen/{order}', [KitchenController::class, 'updateStatus'])->name('kitchen.update_status');
    });

    // Staff Routes
    Route::middleware(['role:staff'])->prefix('staff')->name('staff.')->group(function () {
        Route::get('reservations', [DailyReservationController::class, 'index'])->name('reservations.index');
        Route::patch('reservations/{id}/status', [DailyReservationController::class, 'updateStatus'])->name('reservations.update-status');
        Route::post('orders/{order}/confirm-payment', [StaffOrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
        Route::post('orders/{order}/reject-payment', [StaffOrderController::class, 'rejectPayment'])->name('orders.reject-payment');
        Route::resource('orders', StaffOrderController::class);
    });

    // Customer Routes (Protected)
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
        Route::get('reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
        Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store');
        Route::get('orders/{order}/payment', [CustomerOrderController::class, 'payment'])->name('orders.payment');
        Route::post('orders/{order}/notify-paid', [CustomerOrderController::class, 'notifyPaid'])->name('orders.notify-paid');
    });

});

Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/send', [ChatbotController::class, 'send'])->middleware('throttle:20,1')->name('chatbot.send');
Route::post('/chatbot/reset', [ChatbotController::class, 'reset'])->name('chatbot.reset');
require __DIR__.'/auth.php';
