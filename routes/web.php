<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TestMiddleware;
use App\Http\Controllers\ArticleController;

// Default
Route::get('/', function () {
    return view('welcome');
});

// Home + Author Registration
Route::get('/home',[ArticleController::class, 'home']);
Route::get('/authorForm/{lang?}',[ArticleController::class, 'authorForm']);
// Route articleForm di bagian bawah (middleware)
Route::post('/authorProcess',[ArticleController::class, 'authorProcess']);

// Session
Route::get('/createSession',[ArticleController::class, 'createSession']);
Route::get('/readSession',[ArticleController::class, 'readSession']);
Route::get('/deleteSession',[ArticleController::class, 'deleteSession']);
Route::get('/flashSession', [ArticleController::class, 'flashSession']);

// Test Middleware
Route::middleware(TestMiddleware::class)->group(function (){
    Route::get('/testMid1',[ArticleController::class, 'createSession']);
    Route::get('/testMid2',[ArticleController::class, 'readSession']);
});

// Log In & Log Out
Route::get('/login', [ArticleController::class, 'loginForm']);
Route::post('/loginProcess', [ArticleController::class, 'loginProcess']);
Route::get('/logout', [ArticleController::class, 'logout']);

// Middleware articleForm
Route::middleware('loginCheck')->group(function () {
    Route::get('/articleForm/{lang?}',[ArticleController::class, 'articleForm']);
    Route::post('/articleProcess', [ArticleController::class, 'articleProcess']);
});
