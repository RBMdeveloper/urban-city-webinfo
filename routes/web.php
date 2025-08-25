<?php

use App\Http\Controllers\authcontroller;
use App\Http\Controllers\pages_controller;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EstimateController;
use Illuminate\Support\Facades\Route;

// pages

Route::get('/',[pages_controller::class,'home'])->name('home');
Route::get('/about',[pages_controller::class,'about'])->name('about');
Route::get('/terms',[pages_controller::class,'terms'])->name('terms');
Route::get('/contact',[pages_controller::class,'contact'])->name('contact');
Route::get('/gallery', [GalleryController::class, 'showGallery'])->name('gallery.public');


Route::get('/blogs', [BlogController::class, 'index'])->name('allblogs');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogsdetail');


Route::post('/estimate/store', [EstimateController::class, 'store'])->name('estimate.store');

// pages



// auth
Route::get('/login', [authcontroller::class, 'showLogin'])->name('loginform');
Route::post('/login', [authcontroller::class, 'login'])->name('login');
Route::post('/logout', [authcontroller::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('dashboard');


    // gallery management
    Route::get('/admin/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/admin/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/admin/gallery/{image}', [GalleryController::class, 'destroy'])->name('gallery.destroy');


    // blogs controller
    Route::get('/admin/blogs', [BlogController::class, 'adminIndex'])->name('blogs.index');

    Route::get('/admin/blogs/create', [BlogController::class, 'create'])->name('blogs.create');

    Route::post('/admin/blogs', [BlogController::class, 'store'])->name('blogs.store');

    Route::get('/admin/blogs/{post}/edit', [BlogController::class, 'edit'])->name('blogs.edit');

    Route::put('/admin/blogs/{post}', [BlogController::class, 'update'])->name('blogs.update');

    Route::delete('/admin/blogs/{post}', [BlogController::class, 'destroy'])->name('blogs.destroy');


    // showing extimate form data 
     Route::get('/admin/estimates', [EstimateController::class, 'index'])->name('admin.estimates.index');
    Route::delete('/admin/estimates/{estimate}', [EstimateController::class, 'destroy'])->name('admin.estimates.destroy');


});
// auth