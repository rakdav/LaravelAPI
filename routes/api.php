<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products',ProductController::class);

Route::controller(ProductController::class)->
prefix('products')->group(function () {
    Route::post('{product}/review', 'AddReview')->name('products.add_review') ;
});

Route::controller(UserController::class)->group(function () {
    Route::post('login', 'login')->name('login');
});

//Route::controller(ProductController::class)->
//prefix('products')->group(function () {
//    Route::get('', 'index')->name('products.index') ;
//    Route::get('{product}', 'show')->name('products.show') ;
//    Route::post('', 'store')->name('products.store') ;
//    Route::post('{product}/review', 'review')->name('products.review.store') ;
//    Route::put('{product}', 'update')->name('products.update') ;
//    Route::patch('{product}', 'update')->name('products.update') ;
//    Route::delete('{product}', 'destroy')->name('products.destroy') ;
//});
