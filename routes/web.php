<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



// Admin Dashboard 
Route::middleware(['auth' , AdminMiddleware::class])->group(function () {


    //main page
    Route::get('/index', [DashboardController::class, 'index'])->name('dashboard');

    ##### Category Routes #####
    //Add
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create.page');
    Route::post('/category/create', [CategoryController::class, 'addcategory'])->name('category.add');
    //showall
    Route::get('/category/showall',[CategoryController::class, 'showall'])->name('category.showall');
    //delete
    Route::delete('/category/delete/{id}', [CategoryController::class, 'deletecategory'])->name('category.delete');
    //edit
    Route::get('/category/edit/{id}', [CategoryController::class, 'editcategory'])->name('category.edit');
    Route::put('/category/update/{id}', [CategoryController::class, 'updatecategory'])->name('category.update');
    
    ##### Product Routes #####
    //store
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create.page');
    Route::post('/product/create', [ProductController::class, 'store'])->name('product.store');
    //showall
    Route::get('/product/showall',[ProductController::class, 'showall'])->name('product.showall');
    //delete
    Route::delete('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
    //edit
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');

});

##### frontend routes #####

Route::get('/frontend/theme', [FrontendController::class, 'showfrontend'])->name('dashboard.user');