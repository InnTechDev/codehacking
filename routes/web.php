<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/post/{id}', [App\Http\Controllers\AdminPostController::class, 'post'])->name('post');

Route::post('post/', [App\Http\Controllers\PostCommentsController::class, 'store'])->name('post.store');

Route::resource('admin/comments/reply', App\Http\Controllers\CommentsRepliesController::class);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('admin/medias', App\Http\Controllers\AdminMediaController::class);

Route::post('admin/delete/medias', [App\Http\Controllers\AdminMediaController::class, 'deleteMedia'])->name('admin.delete.media');

Route::resource('admin/categories', App\Http\Controllers\AdminCategoryController::class);

Route::middleware(['admin'])->group(function() {

Route::resource('admin/posts', App\Http\Controllers\AdminPostController::class, ['names'=> [
    'index'     => 'admin.posts.index',
    'create'    => 'admin.posts.create',
    'store'     => 'admin.posts.store',
    'update'    => 'admin.posts.update',
    'destroy'   => 'admin.posts.destroy'
    ]]);

Route::resource('/admin/users', App\Http\Controllers\AdminUsersController::class);

Route::resource('admin/comments', App\Http\Controllers\PostCommentsController::class);

Route::resource('admin/comments/Replies', App\Http\Controllers\CommentsRepliesController::class);

Route::get('admin', function() {
    return view('admin.index');
});

});