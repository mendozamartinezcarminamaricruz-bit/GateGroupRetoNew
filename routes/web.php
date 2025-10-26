<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Livewire\PackingStation;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SkuController;
use App\Http\Controllers\ExpirationController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\EmployeeController;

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

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/packing/{manifest}', PackingStation::class)->name('packing.station');

Route::get('/report/{manifest}', [ReportController::class, 'show'])->name('packing.report');
Route::post('/guardar-sku', [SkuController::class, 'store'])->name('sku.store');
Route::get('/skus', [SkuController::class, 'index'])->name('skus.index');

// Expiration Management Routes
Route::get('/expiration', [ExpirationController::class, 'index'])->name('expiration.index');
Route::get('/api/product-by-sku', [ExpirationController::class, 'getProductBySku'])->name('api.product.sku');

// Consumption Prediction Routes
Route::get('/prediction', [PredictionController::class, 'index'])->name('prediction.index');
Route::get('/prediction/predict', [PredictionController::class, 'predict'])->name('prediction.predict');
Route::get('/api/prediction/predict', [PredictionController::class, 'apiPredict'])->name('api.prediction.predict');

// Employee Efficiency Routes
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');

