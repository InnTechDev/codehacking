<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['admin'])->group(function() {

Route::resource('admin/posts', App\Http\Controllers\AdminPostController::class);

Route::resource('/admin/users', App\Http\Controllers\AdminUsersController::class);

Route::get('admin', function() {
    return view('admin.index');
});

});