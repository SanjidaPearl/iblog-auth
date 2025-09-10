<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('post/create', [PostController::class,'create'])->name('post.create');
    Route::post('post/store', [PostController::class,'store'])->name('post.store');
     Route::get('post/edit/{post}', [PostController::class,'edit'])->name('post.edit');
    Route::put('post/update/{post}', [PostController::class,'update'])->name('post.update');
    Route::delete('post/destroy/{post}', [PostController::class,'destroy'])->name('post.destroy');
    Route::post('post/publish/{post}', [PostController::class,'publish'])->name('post.publish');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('admin/dashboard', [AdminController::class,'index'])->name('admin.dashboard');
      Route::get('category/index', [CategoryController::class,'index'])->name('category.index');
     Route::get('category/create', [CategoryController::class,'create'])->name('category.create');
    Route::post('category/store', [CategoryController::class,'store'])->name('category.store');
    Route::get('category/edit/{category}', [CategoryController::class,'edit'])->name('category.edit');
    Route::post('category/update/{category}', [CategoryController::class,'update'])->name('category.update');
    Route::delete('category/destroy/{category}', [CategoryController::class,'destroy'])->name('category.destroy');
    Route::post('admin/users', [AdminController::class,'users'])->name('admin.users');
});
});

Route::middleware(['auth', 'creator'])->group(function () {
    Route::get('creator/dashboard', [CreatorController::class,'index'])->name('creator.dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class,'index'])->name('dashboard');
});

require __DIR__.'/auth.php';
