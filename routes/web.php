<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
});

Route::view('/register', 'register');
Route::post('/register', [AuthController::class, 'register']);

Route::view('/login', 'login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware('custom.auth')->group(function () {

    Route::get('/dashboard', function () {

        return view('dashboard', [
            'name' => session('user_name')
        ]);

    });
});