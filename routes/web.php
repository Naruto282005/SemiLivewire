<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\PostsIndex; // <-- Import the component

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// This route will render your main Livewire component
Route::get('/posts', PostsIndex::class)->name('posts.index');