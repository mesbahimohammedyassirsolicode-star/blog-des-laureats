<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\calculcontrol;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->whereNumber('id')
    ->name('articles.show');
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');

Route::get('/calculator', [calculcontrol::class, 'index'])
    ->name('calculator');

Route::post('/calculator', [calculcontrol::class, 'calculate'])
    ->name('calculator.calculate');
