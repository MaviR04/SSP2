<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\ContactUs;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProductController;
    

Route::get('/', function () {
return view('welcome');
});

Route::get('/test', function () {
    return "Hello world";
});

Route::get('/hello', [HelloController::class, 'greet'])->name('register.form');

Route::get('/products', [ProductController::class, 'products']) ->name('register.submit');

Route::get('/staff',[StaffController::class,'ShowStaff']);

Route::get('/register',[RegisterController::class,'show']);

Route::post('/register',[RegisterController::class,'submit']);

Route::get('/feedback',[FeedbackController::class,'show']);

Route::post('/feedback',[FeedbackController::class,'submit']);

Route::get('/about',[HelloController::class,'showabout']);


Route::get('/contact', [ContactUs::class, 'show'])->name('contact.show');

Route::post('/contact', [ContactUs::class, 'submit'])->name('contact.submit');

Route::get('/users',[RegisterController::class,'index'])->name('users.index');

Route::get('/sort/{category}', [ProductController::class, 'sort'])->name('products.sort');

Route::get('/users/{id}/edit', [RegisterController::class, 'edit'])->name('users.edit');
Route::put('/users/{id}/update', [RegisterController::class,'update']) ->name('users.update');

Route::delete('/users/{id}/delete',[RegisterController::class,'destroy'])->name('users.delete');
Route::get('posts', [PostController::class, 'index'])->middleware('auth')->name('posts.index'); 


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
