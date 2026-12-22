<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::controller(CategoryController::class)
    ->prefix('categorias')
    ->name('categories.')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{category}', 'show')->name('show');
    });

Route::view('/galeria', 'pages.gallery')->name('gallery');
Route::view('/contacto', 'pages.contact')->name('contact');
