<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/contact', 'contact')->name('contact');
Route::view('/admin', 'admin')->name('admin');
Route::view('/admin/login', 'admin')->name('admin.login');
