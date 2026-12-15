<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\SessionController;
Route::post('/login', [SessionController::class,'login'])->middleware('throttle:6,1');
Route::middleware('auth:sanctum')->group(function () {
 Route::post('/logout', [SessionController::class,'logout']);
 Route::apiResource('members', MemberController::class);
});
