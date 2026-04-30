<?php

use App\Http\Controllers\BejegyzesController;
use App\Http\Controllers\TevekenysegController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/tevekenyseg',[TevekenysegController::class,'index']);
Route::get('/bejegyzes',[BejegyzesController::class,'index']);
Route::get('/bejegyzes/{id}',[BejegyzesController::class,'show']);
Route::post('/bejegyzes',[BejegyzesController::class,'postBejegyzes']);
