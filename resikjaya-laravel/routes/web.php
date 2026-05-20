<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\WorkerApplicationController;
use App\Http\Controllers\WorkerDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/skala-kecil', [PageController::class, 'skalaKecil'])->name('services.small');
Route::get('/skala-besar', [PageController::class, 'skalaBesar'])->name('services.large');

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.process');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/gabung-sebagai-pekerja', [WorkerApplicationController::class, 'create'])->name('workers.join');
Route::post('/gabung-sebagai-pekerja', [WorkerApplicationController::class, 'store'])->name('workers.join.store');

Route::middleware('role:customer')->group(function () {
    Route::get('/order', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/order', [OrderController::class, 'store'])->name('orders.store');
    Route::put('/order/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/order/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
});

Route::middleware('role:worker')->group(function () {
    Route::get('/dashboard', [WorkerDashboardController::class, 'dashboard'])->name('worker.dashboard');
    Route::get('/kegiatan-saya', [WorkerDashboardController::class, 'activities'])->name('worker.activities');
    Route::put('/profile-pekerja', [WorkerDashboardController::class, 'updateProfile'])->name('worker.profile.update');
});

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/customer', [AdminController::class, 'customers'])->name('customers');
    Route::get('/pekerja', [AdminController::class, 'workers'])->name('workers');
    Route::post('/buat-akun-pekerja', [AdminController::class, 'approveWorker'])->name('workers.approve');
    Route::delete('/hapus-user', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::delete('/hapus-pekerja', [AdminController::class, 'destroyWorkerApplication'])->name('workers.destroy');
});
