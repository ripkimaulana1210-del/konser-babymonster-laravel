<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenontonController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application.
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route CRUD Penonton
Route::get('/penonton', [PenontonController::class, 'index']);
Route::get('/penonton/create', [PenontonController::class, 'create']);
Route::post('/penonton/store', [PenontonController::class, 'store']);
Route::get('/penonton/edit/{id}', [PenontonController::class, 'edit']);
Route::post('/penonton/update/{id}', [PenontonController::class, 'update']);
Route::delete('/penonton/delete/{id}', [PenontonController::class, 'delete']);
