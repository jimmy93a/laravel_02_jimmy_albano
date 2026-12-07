<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;

Route::get('/', [PublicController::class, 'homepage']);

Route::get('/chi-siamo', [PublicController::class, 'aboutUs'])->name('about-us');

Route::get('/servizi', [ArticleController::class, 'aboutUs'])->name('services');

Route::get('/servizi/articoli/{id}', [ArticleController::class, 'articoloni'])->name('articoli');
