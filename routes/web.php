<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DatPhongController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhongController as AdminPhongController;
use App\Http\Controllers\Admin\DatPhongController as AdminDatPhongController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// Public Routes - Redirect to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/dang-nhap', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/dang-nhap', [AuthController::class, 'login']);

Route::get('/dang-ky', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/dang-ky', [AuthController::class, 'register']);

Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');

// Admin Routes - Protected by AdminMiddleware
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Quản lý phòng
    Route::resource('phong', AdminPhongController::class);
    
    // Quản lý đặt phòng
    Route::get('/dat-phong', [AdminDatPhongController::class, 'index'])->name('dat-phong.index');
    Route::get('/dat-phong/{id}', [AdminDatPhongController::class, 'show'])->name('dat-phong.show');
    Route::post('/dat-phong/{id}/cap-nhat-trang-thai', [AdminDatPhongController::class, 'updateStatus'])->name('dat-phong.update-status');
    
    // Quản lý người dùng
    Route::resource('user', AdminUserController::class);
});

// Protected Routes - Customer
Route::middleware(['auth'])->group(function () {
    
    // Trang chủ - Danh sách phòng
    Route::get('/trang-chu', [CustomerController::class, 'index'])->name('home');
    
    // Chi tiết phòng
    Route::get('/phong/{id}', [CustomerController::class, 'show'])->name('phong.show');
    
    // API: Lấy thông tin chi tiết phòng
    Route::get('/api/phong/{id}', [CustomerController::class, 'getDetailApi'])->name('phong.detail.api');
    
    // Đặt phòng
    Route::prefix('dat-phong')->name('dat-phong.')->group(function () {
        Route::get('/tao/{phongId}', [DatPhongController::class, 'create'])->name('create');
        Route::post('/luu', [DatPhongController::class, 'store'])->name('store');
        Route::get('/{id}', [DatPhongController::class, 'show'])->name('show');
        Route::get('/danh-sach/cua-toi', [DatPhongController::class, 'index'])->name('index');
        Route::post('/{id}/huy', [DatPhongController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/danh-gia', [DatPhongController::class, 'rate'])->name('rate');
    });

    // Thông tin cá nhân
    Route::get('/thong-tin-ca-nhan', [App\Http\Controllers\ProfileController::class, 'show'])->name('customer.profile');
    Route::get('/thong-tin-ca-nhan/chinh-sua', [App\Http\Controllers\ProfileController::class, 'edit'])->name('customer.profile.edit');
    Route::put('/thong-tin-ca-nhan/cap-nhat', [App\Http\Controllers\ProfileController::class, 'update'])->name('customer.profile.update');
    Route::get('/thong-tin-ca-nhan/doi-mat-khau', [App\Http\Controllers\ProfileController::class, 'editPassword'])->name('customer.profile.edit-password');
    Route::put('/thong-tin-ca-nhan/cap-nhat-mat-khau', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('customer.profile.update-password');
});
