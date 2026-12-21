<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'portfolio')->name('home');
Route::view('/politica-de-privacidade', 'legal.privacy')->name('privacy');
Route::view('/politica-de-cookies', 'legal.cookies')->name('cookies');
Route::view('/termos-de-uso', 'legal.terms')->name('terms');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/llms.txt', [SeoController::class, 'llms']);

Route::post('/contato', ContactController::class)
    ->middleware('throttle:5,1')
    ->name('contact');
