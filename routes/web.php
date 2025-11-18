<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get("/test/{x?}/{y?}",[TestController::class,"all"]);

//categories
Route::get("/categories",[CategoryController::class,"all"])->middleware('auth');
Route::get("/categories/show/{id}",[CategoryController::class,"show"]);



//books
Route::get("/books",[BookController::class,"all"]);
Route::get("/books/show/{id}",[BookController::class,"show"]);






Route::middleware('guest')->group(function(){

        Route::get("register",[AuthController::class,"registerForm"]);
        Route::post("register",[AuthController::class,"register"]);


        Route::get("/",[AuthController::class,"loginForm"]);
        Route::post("login",[AuthController::class,"login"]);

});

Route::middleware('auth')->group(function(){

        Route::get("/categories/create",[CategoryController::class,"create"]);
        Route::post("/categories",[CategoryController::class,"store"]);
        Route::get("/categories/edit/{id}",[CategoryController::class,"edit"]);
        Route::put("/categories/{id}",[CategoryController::class,"update"]);
        Route::delete("/categories/{id}",[CategoryController::class,"delete"]);

        Route::get("/books/create",[BookController::class,"create"]);
        Route::post("/books",[BookController::class,"store"]);
        Route::get("/books/edit/{id}",[BookController::class,"edit"]);
        Route::put("/books/{id}",[BookController::class,"update"]);
        Route::delete("/books/{id}",[BookController::class,"delete"]);

        Route::post("logout",[AuthController::class,"logout"]);

});

Route::get('users',[UserController::class,'all'])->middleware('is_admin');