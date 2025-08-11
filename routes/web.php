<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Models\Blog;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    $blogs = Blog::with('user')->latest()->get(); // Retrieve blogs with user data
    return view('welcome', ['blogs' => $blogs]);
});
//User LogIn
Route::post('login', [AuthController::class, 'login']);
//User Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
//User Registration
Route::post('/register', [AuthController::class, 'register']);



 Route::get('/login', [AuthController::class, 'loginForm'])->name('login');

 Route::get('/register', [AuthController::class, 'registerForm'])->name('register');

 Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

 
require __DIR__. '/blog.php';