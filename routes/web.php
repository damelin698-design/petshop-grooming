<?php

use App\Http\Controllers\HewanController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\KembaliController;
use App\Http\Controllers\PemilikController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hewan', [HewanController::class, 'index']);
Route::get('/hewan/create', [HewanController::class, 'create']);
Route::post('/hewan/store', [HewanController::class, 'store']);
Route::get('/hewan/{id}/show', [HewanController::class, 'show']);
Route::get('/hewan/{id}/edit', [HewanController::class, 'edit']);
Route::put('/hewan/{id}', [HewanController::class, 'update']);
Route::delete('/hewan/{id}', [HewanController::class, 'destroy']);

Route::get('/info', [InfoController::class, 'info']);
Route::get('/info/create', [InfoController::class, 'create']);
Route::post('/info/create', [InfoController::class, 'store']);
Route::get('/info/{id}/edit', [InfoController::class, 'edit']);
Route::put('/info/{id}/edit', [InfoController::class, 'update']);
Route::delete('/info/{id}/delete', [InfoController::class, 'destroy']);

Route::get('/kembali', [KembaliController::class, 'index']);
Route::get('/kembali/create', [KembaliController::class, 'create']);
Route::post('/kembali/create', [KembaliController::class, 'store']);
Route::get('/kembali/{id}/edit', [KembaliController::class, 'edit']);
Route::put('/kembali/{id}/edit', [KembaliController::class, 'update']);
Route::delete('/kembali/{id}/delete', [KembaliController::class, 'destroy']);

Route::get('/pemilik', [PemilikController::class, 'index']);
Route::get('/pemilik/create', [PemilikController::class, 'create']);
Route::post('/pemilik/store', [PemilikController::class, 'store']);
Route::get('/pemilik/{id}/edit', [PemilikController::class, 'edit']);
Route::put('/pemilik/{id}', [PemilikController::class, 'update']);
Route::delete('/pemilik/{id}', [PemilikController::class, 'destroy']);
