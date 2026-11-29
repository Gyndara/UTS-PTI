<?php

use App\Http\Controllers\Admin\BookingManagementController as AdminBookingManagementController;
use App\Http\Controllers\Admin\LabController as AdminLabController;
use App\Http\Controllers\Admin\LabFacilityController as AdminLabFacilityController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LabController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/labs', [LabController::class, 'index'])->name('labs.index');
    Route::get('/labs/{lab}', [LabController::class, 'show'])->name('labs.show');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', function () {
            return view('auth.status', [
                'pageTitle' => 'Area Admin',
                'areaDescription' => 'Anda mengakses halaman khusus role admin.',
            ]);
        })->name('admin.index');

        Route::resource('admin/labs', AdminLabController::class)->names('admin.labs');
        Route::resource('admin/lab-facilities', AdminLabFacilityController::class)->names('admin.lab-facilities');

        Route::get('/admin/bookings', [AdminBookingManagementController::class, 'index'])->name('admin.bookings.index');
        Route::get('/admin/bookings/{booking}', [AdminBookingManagementController::class, 'show'])->name('admin.bookings.show');
        Route::patch('/admin/bookings/{booking}/approve', [AdminBookingManagementController::class, 'approve'])->name('admin.bookings.approve');
        Route::patch('/admin/bookings/{booking}/reject', [AdminBookingManagementController::class, 'reject'])->name('admin.bookings.reject');
        Route::patch('/admin/bookings/{booking}/cancel', [AdminBookingManagementController::class, 'cancel'])->name('admin.bookings.cancel');
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/mahasiswa', function () {
            return view('auth.status', [
                'pageTitle' => 'Area Mahasiswa',
                'areaDescription' => 'Anda mengakses halaman khusus role mahasiswa.',
            ]);
        })->name('mahasiswa.index');

        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    });
});
