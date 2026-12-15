<?php

use App\Http\Controllers\PortfolioContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'portfolio')->name('portfolio');

Route::post('/contact', PortfolioContactController::class)
    ->middleware('throttle:5,1')
    ->name('portfolio.contact');
