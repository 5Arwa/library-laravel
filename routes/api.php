<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiCategoryController;
use App\Http\Controllers\ApiAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/categories',[ApiCategoryController::class,'all']);
Route::get('/categories/show/{id}',[ApiCategoryController::class,'show']);


Route::post('/categories/create',[ApiCategoryController::class,'store'])->middleware('api_auth');
Route::put('/categories/update/{id}',[ApiCategoryController::class,'update'])->middleware('api_auth');
Route::delete('/categories/delete/{id}',[ApiCategoryController::class,'delete'])->middleware('api_auth');

Route::post('/register',[ApiAuthController::class,'register']);
Route::post('/login',[ApiAuthController::class,'login']);
Route::post('/logout',[ApiAuthController::class,'logout'])->middleware('api_auth');
