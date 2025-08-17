<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightController;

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

Route::get('/weight_logs', [WeightController::class, 'index']);
Route::get('/weight_logs/update', [WeightController::class, 'update']);
Route::get('/weight_logs/goal_setting', [WeightController::class, 'setting']);


Route::get('register/step1', [WeightController::class, 'step1']);
Route::get('register/step2', [WeightController::class, 'step2']);
Route::get('/login', [WeightController::class, 'login']);