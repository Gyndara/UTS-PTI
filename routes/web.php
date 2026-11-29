<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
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

    // Placeholder routes for verifying auth & role protection in Tahap 1A
    // (will be expanded in Tahap 1B with layouts.app and DashboardController).
    Route::get('/dashboard', function () {
        return view('auth.status', [
            'pageTitle' => 'Dashboard Autentikasi',
            'areaDescription' => 'Halaman privat terautentikasi. Dashboard lengkap akan dibangun pada Tahap 1B.',
        ]);
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', function () {
            return view('auth.status', [
                'pageTitle' => 'Area Admin',
                'areaDescription' => 'Anda mengakses halaman khusus role admin.',
            ]);
        })->name('admin.index');
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/mahasiswa', function () {
            return view('auth.status', [
                'pageTitle' => 'Area Mahasiswa',
                'areaDescription' => 'Anda mengakses halaman khusus role mahasiswa.',
            ]);
        })->name('mahasiswa.index');
    });
});
