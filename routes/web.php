<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: '.$param1;
});

Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'NIM saya: '.$param1;
});

Route::get('/mahasiswa/detail', function () {
    return view('mahasiswa.detail');
});

Route::get('/mahasiswa/profile', function () {
    return view('mahasiswa.profile');
});

Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::post('/question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('checkislogin')
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Hanya Super Admin yang dapat mengelola data User
    Route::middleware(['checkrole:Super Admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Super Admin dan Mitra dapat mengelola data Pelanggan
    Route::middleware(['checkrole:Super Admin,Mitra'])->group(function () {
        Route::resource('pelanggan', PelangganController::class);
    });
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');




