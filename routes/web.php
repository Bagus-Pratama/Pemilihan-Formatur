<?php

use App\Http\Controllers\AdminResetController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormaturController;
use App\Http\Controllers\VoterController;


Route::get('/vote', [VoterController::class, 'showTokenForm'])
    ->name('vote.token');

Route::post('/vote/validate', [VoterController::class, 'validateToken'])
    ->name('vote.validate');

Route::get('/vote/index', [VoterController::class, 'index'])
    ->name('vote.index');

Route::post('/vote/store', [VoterController::class, 'store'])
    ->name('vote.store');

Route::get('/', [DashboardController::class, 'direct'])->name('direct');





Route::get('/login', [AuthController::class, 'login_view'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'result'])->name('home.admin');

    Route::resource('formatur', FormaturController::class)->except('show');

    Route::post('/voters/generate', [VoterController::class, 'generate'])
    ->name('voters.generate');

    Route::get('/voters', [VoterController::class, 'indexToken'])
        ->name('voters.index');

    Route::post('/reset/election', [AdminResetController::class, 'resetElection'])
    ->name('admin.reset.election');

    Route::post('/reset/tokens', [AdminResetController::class, 'resetTokens'])
        ->name('admin.reset.tokens');

    Route::get('/voters/export', [VoterController::class, 'export'])
    ->name('voters.export');
});