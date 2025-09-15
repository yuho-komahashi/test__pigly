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
    Route::post('/login',[LoginController::class, 'login'])->name('login.submit');

    Route::get('register/step1', [RegisterController::class, 'showStep1'])->name('register.step1');
    Route::post('register/step1', [RegisterController::class, 'handleStep1'])->name('register.step1.submit');
    Route::get('register/step2', [RegisterController::class, 'showStep2'])->name('register.step2');
    Route::post('register/step2', [RegisterController::class, 'handleStep2'])->name('register.step2.submit');
});

Route::middleware('auth')->group(function(){
    Route::get('/weight_logs', [WeightController::class, 'index'])->name('weight_logs.index'); //管理画面の表示

    Route::post('/weight_logs/create',[WeightController::class, 'store'])->name('weight_logs.store'); //新規データ登録

    Route::get('/weight_logs/goal_setting', [WeightController::class, 'edit'])->name('weight_logs.edit'); //目標体重設定ページを表示
    Route::patch('/weight_logs/goal_setting', [WeightController::class, 'targetUpdate'])->name('weight_logs.target_update'); //目標体重設定ページを更新

    Route::get('/weight_logs/{weightLogId}', [WeightController::class, 'show'])->name('weight_logs.show'); //体重詳細ページを表示
    Route::patch('/weight_logs/{weightLogId}/update', [WeightController::class, 'update'])->name('weight_logs.update'); //体重詳細ページを更新
    Route::delete('/weight_logs/{weightLogId}/delete', [WeightController::class, 'destroy'])->name('weight_logs.destroy'); //体重詳細ページを削除

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});





