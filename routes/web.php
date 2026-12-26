<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormaturController;

Route::get('/', [DashboardController::class, 'home'])->name('home.client');


Route::get('/login', [AuthController::class, 'login_view'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/admin/dashboard', [DashboardController::class, 'indexAdmin'])->middleware('auth')->name('home.admin');


//CRUD Formatur
Route::resource('formatur', FormaturController::class)->except('show');