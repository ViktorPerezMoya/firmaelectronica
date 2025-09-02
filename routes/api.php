<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/hola-mundo',[TestController::class,'test']);
Route::post('/ver-certificado',[TestController::class,'verCertificado']);
Route::post('/firmar-con-imagen',[TestController::class,'firmarConImagen']);
Route::post('/firmar-digitalmente',[TestController::class,'firmarDigitalmente']);
