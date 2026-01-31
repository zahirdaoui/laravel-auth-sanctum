<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;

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



Route::controller(RegisterController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
});

Route::get('/login', function() {
    return response()->json(['message' => 'Login route']);
})->name('login');

Route::middleware('auth:sanctum')->group(function(){
  Route::controller(RegisterController::class)->group(function(){
    Route::get('profile','profile');
     Route::get('user','user');
     Route::post('logout','logout');
  });
});
