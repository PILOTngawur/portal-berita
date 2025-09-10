<?php

use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;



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

// Route::get('/', [TestController::class, 'home']) ->name('home');
Route::get('/', [DashboardController::class, 'home']) ->name('home');
Route::get('/about', [DashboardController::class, 'about']) ->name('about');
Route::get('/pendataan', [TestController::class, 'pendataan']) ->name('pendataan');
Route::get('/data/{nama}', [TestController::class, 'datanama']) ->name('data-nama');
Route::get('/daftar', [TestController::class, 'daftar']) ->name('daftar');
Route::post('/kirim', [TestController::class, 'kirim']) ->name('kirim');


Route::middleware('auth')->group(function () {
    
//create data
Route::get('/categories/categories', [CategoriesController::class, 'create'])->name('category.create');
Route::post('/categories/store', [CategoriesController::class, 'store'])->name('category.store');

//Read data category
Route::get('/categories', [CategoriesController::class, 'index'])->name('category.index');

//Update data
Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('category.edit');
Route::put('/categories/{id}', [CategoriesController::class, 'update'])->name('category.update');

//delete
Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');



//CRUD NEws
Route::resource('news', NewsController::class);

//Profile
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.edit');



Route::post('/comment/{news_id}', [CommentController::class, 'store'])->name('comment.store');


});

Route::get('/categories/{id}', [CategoriesController::class, 'show'])->name('category.show');
Route::get('/news/detail/{id}', [NewsController::class, 'detail'])->name('news.detail');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

