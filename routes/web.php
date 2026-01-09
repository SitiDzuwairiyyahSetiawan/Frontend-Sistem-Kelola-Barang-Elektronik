<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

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

Route::get('/', [DashboardController::class, 'index'])->name('dashboardindex');
Route::get('/create', [DashboardController::class, 'create'])->name('dashboardcreate');
Route::post('/create', [DashboardController::class, 'store'])->name('dashboardstore');
Route::get('/edit/{id}', [DashboardController::class, 'edit'])->name('dashboardedit');
Route::put('/update/{id}', [DashboardController::class, 'update'])->name('dashboardupdate');
Route::delete('/destroy/{id}', [DashboardController::class, 'destroy'])->name('dashboardestroy');
Route::get('/api/test', [DashboardController::class, 'testApi']);
