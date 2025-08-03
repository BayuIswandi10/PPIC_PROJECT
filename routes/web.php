<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HalamanAwalController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [HalamanAwalController::class, 'index']);

//Routes Login
Route::get('login',[AuthController::class,'index'])->name('auth.login');
Route::get('login/action',[AuthController::class,'loginAction'])->name('auth.action');

//Routes Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('Dashboard.dashboard');

//Routes Material 
Route::get('material',[MaterialController::class,'index'])->name('material.index');
Route::get('material/create',[MaterialController::class,'create'])->name('material.create');
Route::post('material',[MaterialController::class,'store'])->name('material.store');
Route::get('material/{id}/edit',[MaterialController::class,'edit'])->name('material.edit');
Route::put('material/{id}',[MaterialController::class,'update'])->name('material.update');
Route::delete('material/{id}',[MaterialController::class,'destroy'])->name('material.destroy');

//Routes Produk 
Route::get('produk',[ProdukController::class,'index'])->name('produk.index');
Route::get('produk/create',[ProdukController::class,'create'])->name('produk.create');
Route::post('produk',[ProdukController::class,'store'])->name('produk.store');
Route::get('produk/{id}/edit',[ProdukController::class,'edit'])->name('produk.edit');
Route::put('produk/{id}',[ProdukController::class,'update'])->name('produk.update');
Route::delete('produk/{id}',[ProdukController::class,'destroy'])->name('produk.destroy'); 
Route::get('produk/{id}/details', [ProdukController::class, 'details'])->name('produk.details'); 


//Route Aktivitas
Route::get('aktivitas',[AktivitasController::class,'index'])->name('aktivitas.index');
Route::get('aktivitas/create',[AktivitasController::class,'create'])->name('aktivitas.create');
Route::post('aktivitas',[AktivitasController::class,'store'])->name('aktivitas.store');
Route::get('/get-materials/{produkId}', [ProdukController::class, 'getMaterials']);