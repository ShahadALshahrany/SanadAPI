<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\WebHelpRequestController;

Route::get('/', [PageController::class, 'home']);
Route::get('/login-page', [PageController::class, 'loginPage']);
Route::get('/register-page', [PageController::class, 'registerPage']);
Route::get('/dashboard', [PageController::class, 'dashboard']);
Route::get('/help-requests', [PageController::class, 'helpRequests']);
Route::get('/help-requests/create', [PageController::class, 'createHelpRequest']);
Route::post('/help-requests/store', [WebHelpRequestController::class, 'store']);