<?php

use App\Http\Controllers\NameController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/name/{name}',[NameController::class, 'show']);
Route::get('/names', [NameController::class, 'index']);
Route::post('/name', [NameController::class, 'store']);