<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroupMemberController;
Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [GroupMemberController::class,'index'])->name('dashboard');
    Route::resource('group-members', GroupMemberController::class)->except(['index','show']);
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');
});
