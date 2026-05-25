<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::post('/register', RegisterController::class);
Route::post('/login', LoginController::class);

Route::get('/job-categories', [JobCategoryController::class, 'index']);
Route::get('/jobs', [JobController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);
    Route::get('/user', UserController::class);

    Route::get('/my-bids/summary', [BidController::class, 'summary']);
    Route::get('/my-bids', [BidController::class, 'myBids']);
    Route::get('/jobs/{id}/has-bid', [BidController::class, 'hasBid'])->whereNumber('id');
    Route::post('/jobs/{id}/bids', [BidController::class, 'store'])->whereNumber('id');
});

Route::get('/jobs/{slug}', [JobController::class, 'show']);
