<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware('guest')->group(function(){
    Route::get('/login',[LoginController::class,'showLoginForm'])->name('login');
    Route::post('/login',[LoginController::class, 'login']);

    Route::get('register/step1', [RegisterController::class, 'showStep1']);
    Route::post('register/step1', [RegisterController::class, 'handleStep1']);
    Route::get('register/step2', [RegisterController::class, 'showStep2']);
    Route::post('register/step2', [RegisterController::class, 'handleStep2']);
});

Route::middleware('auth')->group(function(){
    Route::get('/weight_logs', [WeightController::class, 'index']);
    Route::get('/weight_logs/create',[WeightController::class, 'create']);
    Route::post('/weight_logs', [WeightController::class, 'store']);
    Route::get('/weight_logs/goal_setting', [WeightController::class, 'edit']);
    Route::get('/weight_logs/{weightLogId}', [WeightController::class, 'show']);
    Route::patch('/weight_logs/{weightLogId}/update', [WeightController::class, 'update']);

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});





