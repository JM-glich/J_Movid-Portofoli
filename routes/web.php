<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeatController;

Route::get('/', [App\Http\Controllers\BeatController::class, 'index']);
Route::get('/projects', [BeatController::class, 'projects']);
Route::get('/skills', [BeatController::class, 'skills']);

Route::get('/upload', [BeatController::class, 'create']);
Route::post('/upload', [BeatController::class, 'store']);

Route::delete('/beat/{id}', [BeatController::class, 'destroy']);
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|


Route::get('/', function () {
    return view('home');
});
*/