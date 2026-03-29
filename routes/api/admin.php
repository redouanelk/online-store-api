<?php

use App\Http\Controllers\Admin\authController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->controller(authController::class)->group(function(){
    Route::post('/login','login');
});
