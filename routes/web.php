<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/hello/{name?}', [PageController::class, 'hello']);
Route::get('/user/{id}', [PageController::class, 'show']);

