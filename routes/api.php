<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/site', [PortfolioController::class, 'site']);
Route::get('/projects', [PortfolioController::class, 'projects']);
Route::get('/projects/{slug}', [PortfolioController::class, 'showProject']);
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact');
Route::post('/events', [AnalyticsController::class, 'store'])->middleware('throttle:events');
