<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\CustomerAuthController;

Route::post('/customer/register', [CustomerAuthController::class, 'apiRegister']);
Route::post('/customer/login', [CustomerAuthController::class, 'apiLogin']);
Route::middleware('auth:sanctum')->post('/customer/logout', [CustomerAuthController::class, 'apiLogout']);

Route::get('/products/digiflazz', [ProductController::class, 'apiDigiflazz']);
Route::get('/products/free-fire', [ProductController::class, 'apiFreeFire']);
Route::post('/products/digiflazz/order', [ProductController::class, 'apiOrderDigiflazz']);
Route::get('/products/topup', [ProductController::class, 'apiAllDigiflazz']);
Route::get('/products/joki', [ProductController::class, 'apiJoki']);
Route::get('/products/akun', [ProductController::class, 'apiAkun']);
