<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('/admin/users', App\Http\Controllers\AdminUsersController::class);

Route::get('admin', function() {
    return view('admin.index');
});
