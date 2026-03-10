<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;


Route::middleware('web')->prefix('admin')->group(function () {
    Route::middleware('auth')->group(function () {

        Route::get('dashboard', function () {
            return view('dashboard.index');
        })->name('admin.dashboard');

        Route::prefix('user')->name('admin.')->controller(UserController::class)->group(function () {
            Route::get('', 'index')->name('user.index');
            Route::post('', 'store')->name('user.store');
            Route::put('{id}', 'update')->name('user.update');
            Route::delete('{id}', 'destroy')->name('user.destroy');
        });

        Route::prefix('categories')->name('admin.')->controller(CategoryController::class)->group(function () {
            Route::get('', 'index')->name('categories.index');
            Route::post('', 'store')->name('categories.store');
            Route::put('{id}', 'update')->name('categories.update');
            Route::delete('{id}', 'destroy')->name('categories.destroy');
        });

        Route::prefix('article')->controller(ArticleController::class)->group(function () {
            Route::get('', 'index')->name('admin.article.index');
            Route::get('create', 'create')->name('admin.article.create');
            Route::post('', 'store')->name('admin.article.store');
            Route::get('edit/{id}', 'edit')->name('admin.article.edit');
            Route::put('{id}', 'update')->name('admin.article.update');
            Route::delete('{id}', 'destroy')->name('admin.article.destroy');
        });

        Route::prefix('tag')->controller(TagController::class)->group(function () {
            Route::get('', 'index')->name('admin.tag.index');
            Route::post('', 'store')->name('admin.tag.store');
            Route::get('create', 'create')->name('admin.tag.create');
            Route::put('{id}', 'update')->name('admin.tag.update');
            Route::delete('{id}', 'destroy')->name('admin.tag.destroy');
        });
    });
});





