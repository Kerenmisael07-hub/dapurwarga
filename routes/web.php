<?php

use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminInfoRtController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\InfoRtController as AdminCommunityInfoRtController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuLikeController;
use App\Http\Controllers\ServiceController as PublicServiceController;
use App\Http\Controllers\ServiceOptionController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\ServiceSettingsController;
use App\Http\Controllers\Seller\MenuController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\Seller\ServiceController as SellerServiceController;
use App\Http\Controllers\Seller\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/jadwal-kuliner', [HomeController::class, 'jadwalKuliner'])->name('jadwal-kuliner');
Route::get('/info-rt', [HomeController::class, 'infoRt'])->name('info-rt');
Route::get('/info-rt/{rtContent:slug}', [HomeController::class, 'infoRtDetail'])->name('info-rt.show');
Route::get('/cari', [HomeController::class, 'search'])->name('search');
Route::post('/menu/{menu}/suka', [MenuLikeController::class, 'toggle'])
    ->middleware('throttle:60,1')
    ->name('menus.like');
Route::get('/layanan', [PublicServiceController::class, 'index'])->name('layanan');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
Route::redirect('/register/layanan', '/register')->name('register.layanan');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/seller/dashboard', [SellerController::class, 'index'])->name('seller.dashboard');
    Route::post('/seller/lapak/toggle', [SellerController::class, 'toggleLapak'])->name('seller.lapak.toggle');
    Route::get('/seller/menu/create', [MenuController::class, 'create'])->name('seller.menu.create');
    Route::post('/seller/menu', [MenuController::class, 'store'])->name('seller.menu.store');
    Route::get('/seller/menu/{menu}/edit', [MenuController::class, 'edit'])->name('seller.menu.edit');
    Route::put('/seller/menu/{menu}', [MenuController::class, 'update'])->name('seller.menu.update');
    Route::delete('/seller/menu/{menu}', [MenuController::class, 'destroy'])->name('seller.menu.destroy');
    Route::post('/seller/menu/{menu}/toggle', [MenuController::class, 'toggle'])->name('seller.menu.toggle');
    Route::post('/seller/menu/{menu}/stock', [MenuController::class, 'adjustStock'])->name('seller.menu.stock');

    Route::get('/seller/layanan', [SellerServiceController::class, 'index'])->name('seller.services.index');
    Route::get('/seller/layanan/create', [SellerServiceController::class, 'create'])->name('seller.services.create');
    Route::post('/seller/layanan', [SellerServiceController::class, 'store'])->name('seller.services.store');
    Route::get('/seller/layanan/{service}/edit', [SellerServiceController::class, 'edit'])->name('seller.services.edit');
    Route::put('/seller/layanan/{service}', [SellerServiceController::class, 'update'])->name('seller.services.update');
    Route::delete('/seller/layanan/{service}', [SellerServiceController::class, 'destroy'])->name('seller.services.destroy');

    Route::get('/seller/pesanan', [OrderController::class, 'index'])->name('seller.pesanan.index');
    Route::post('/seller/pesanan', [OrderController::class, 'store'])->name('seller.pesanan.store');
    Route::patch('/seller/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('seller.pesanan.status');
    Route::delete('/seller/pesanan/{order}', [OrderController::class, 'destroy'])->name('seller.pesanan.destroy');
    Route::get('/seller/pengaturan', [SettingsController::class, 'edit'])->name('seller.pengaturan.edit');
    Route::put('/seller/pengaturan', [SettingsController::class, 'update'])->name('seller.pengaturan.update');

    Route::get('/layanan/dashboard', [PublicServiceController::class, 'dashboard'])->name('layanan.dashboard');
    Route::get('/layanan/opsi', [ServiceOptionController::class, 'index'])->name('layanan.opsi.index');
    Route::post('/layanan/opsi', [ServiceOptionController::class, 'store'])->name('layanan.opsi.store');
    Route::delete('/layanan/opsi/{option}', [ServiceOptionController::class, 'destroy'])->name('layanan.opsi.destroy');
    Route::get('/layanan/pesanan', [ServiceOrderController::class, 'index'])->name('layanan.pesanan.index');
    Route::post('/layanan/pesanan', [ServiceOrderController::class, 'store'])->name('layanan.pesanan.store');
    Route::patch('/layanan/pesanan/{order}/status', [ServiceOrderController::class, 'updateStatus'])->name('layanan.pesanan.status');
    Route::delete('/layanan/pesanan/{order}', [ServiceOrderController::class, 'destroy'])->name('layanan.pesanan.destroy');
    Route::get('/layanan/pengaturan', [ServiceSettingsController::class, 'edit'])->name('layanan.pengaturan.edit');
    Route::put('/layanan/pengaturan', [ServiceSettingsController::class, 'update'])->name('layanan.pengaturan.update');
    Route::get('/layanan/create', [PublicServiceController::class, 'create'])->name('layanan.create');
    Route::post('/layanan', [PublicServiceController::class, 'store'])->name('layanan.store');
    Route::get('/layanan/{service}/edit', [PublicServiceController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{service}', [PublicServiceController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{service}', [PublicServiceController::class, 'destroy'])->name('layanan.destroy');
    Route::post('/layanan/{service}/toggle', [PublicServiceController::class, 'toggleStatus'])->name('layanan.toggle');

    Route::middleware('role:admin,superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
        Route::get('/menus', [AdminContentController::class, 'menus'])->name('menus.index');
        Route::delete('/menus/{menu}', [AdminContentController::class, 'destroyMenu'])->name('menus.destroy');
        Route::patch('/menus/{menu}/toggle', [AdminContentController::class, 'toggleMenu'])->name('menus.toggle');
        Route::get('/services', [AdminContentController::class, 'services'])->name('services.index');
        Route::delete('/services/{service}', [AdminContentController::class, 'destroyService'])->name('services.destroy');
        Route::patch('/services/{service}/toggle', [AdminContentController::class, 'toggleService'])->name('services.toggle');
        Route::get('/orders', [AdminContentController::class, 'orders'])->name('orders.index');
        Route::patch('/orders/{order}/status', [AdminContentController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/info-rt', [AdminInfoRtController::class, 'index'])->name('info-rt.index');
        Route::get('/info-rt/gallery', [AdminInfoRtController::class, 'gallery'])->name('info-rt.gallery.index');
        Route::post('/info-rt/gallery', [AdminInfoRtController::class, 'storeGallery'])->name('info-rt.gallery.store');
        Route::delete('/info-rt/gallery/{gallery}', [AdminInfoRtController::class, 'destroyGallery'])->name('info-rt.gallery.destroy');
        Route::get('/info-rt/create', [AdminInfoRtController::class, 'create'])->name('info-rt.create');
        Route::post('/info-rt', [AdminInfoRtController::class, 'store'])->name('info-rt.store');
        Route::get('/info-rt/{rtContent}/edit', [AdminInfoRtController::class, 'edit'])->name('info-rt.edit');
        Route::put('/info-rt/{rtContent}', [AdminInfoRtController::class, 'update'])->name('info-rt.update');
        Route::patch('/info-rt/{rtContent}/toggle', [AdminInfoRtController::class, 'toggle'])->name('info-rt.toggle');
        Route::delete('/info-rt/{rtContent}', [AdminInfoRtController::class, 'destroy'])->name('info-rt.destroy');

        Route::get('/info-rt-community', [AdminCommunityInfoRtController::class, 'index'])->name('info-rt.community');
        Route::post('/info-rt-community/settings', [AdminCommunityInfoRtController::class, 'updateSettings'])->name('info-rt.community.settings.update');
        Route::post('/info-rt-community/announcements', [AdminCommunityInfoRtController::class, 'storeAnnouncement'])->name('info-rt.community.announcements.store');
        Route::put('/info-rt-community/announcements/{announcement}', [AdminCommunityInfoRtController::class, 'updateAnnouncement'])->name('info-rt.community.announcements.update');
        Route::delete('/info-rt-community/announcements/{announcement}', [AdminCommunityInfoRtController::class, 'destroyAnnouncement'])->name('info-rt.community.announcements.destroy');
        Route::post('/info-rt-community/contacts', [AdminCommunityInfoRtController::class, 'storeContact'])->name('info-rt.community.contacts.store');
        Route::put('/info-rt-community/contacts/{contact}', [AdminCommunityInfoRtController::class, 'updateContact'])->name('info-rt.community.contacts.update');
        Route::delete('/info-rt-community/contacts/{contact}', [AdminCommunityInfoRtController::class, 'destroyContact'])->name('info-rt.community.contacts.destroy');
        Route::post('/info-rt-community/gallery', [AdminCommunityInfoRtController::class, 'storeGallery'])->name('info-rt.community.gallery.store');
        Route::delete('/info-rt-community/gallery/{gallery}', [AdminCommunityInfoRtController::class, 'destroyGallery'])->name('info-rt.community.gallery.destroy');
    });

    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'superadmin'])->name('dashboard');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
