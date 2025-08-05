<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get("/error", function () {
    return view('error_404');
});

Route::get("/admin", function () {
    return view('admin_panel');
});


Route::get("/", function () {
    return view('index');
})->name('index');


Route::get('/about', function () {
    return view('components.pages.about');
})->name('about');


Route::get('/join', function () {
    return view('join_line');
})->name('join_line');

Route::get('/service', function (){
    return view('components.pages.service.service');
})->name('service');

Route::get('/paid-services', function (){
    return view('components.pages.service.paid_services');
})->name('service_paid');

Route::get('/tender', function (){
    return view('components.pages.tenders');
})->name('tender');



















Route::get('/register', function () {
    return view('components.auth.reg_user_1');
})->name('register');

Route::get('/register_comp', function () {
    return view('components.auth.reg_com_1');
})->name('register_comp');

Route::get('/register/2', function () {
    return view('components.auth.reg_user_2');
})->name('register_2');

Route::get('/register_comp/2', function () {
    return view('components.auth.reg_com_2');
})->name('register_comp_2');

Route::get('/login', function () {
    return view('components.auth.log_in');
})->name('login');




//Route::post('/register', [AuthController::class, 'register']);
//Route::post('/login', [AuthController::class, 'login']);
//
//Route::middleware('auth:api')->group(function () {
//    Route::get('/me', [AuthController::class, 'me']);
//    Route::post('/logout', [AuthController::class, 'logout']);
//});


