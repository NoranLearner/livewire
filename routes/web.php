<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Laravel

Route::resource('/posts', PostController::class);

// First Way

Route::get('/livewire/posts', [PostController::class, 'index_livewire'])->name('posts.index_livewire');

Route::get('/livewire/posts/create', [PostController::class, 'create_livewire'])->name('posts.create_livewire');

// Route::get('/livewire/posts/{$post_id}/edit', [PostController::class, 'edit_livewire']);
Route::get('/livewire/post/{post_id}/edit', [PostController::class, 'edit_livewire'])->name('posts.edit_livewire');

Route::get('/livewire/post/{post_id}/show', [PostController::class, 'show_livewire'])->name('posts.show_livewire');

Route::get('/livewire/post/{post_id}/show', [PostController::class, 'delete_livewire'])->name('posts.delete_livewire');

// Second Way

Route::get('/dynamic/posts', [PostController::class, 'index_dynamic'])->name('posts.index_dynamic');
