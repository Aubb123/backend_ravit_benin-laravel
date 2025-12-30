<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\MainController;
use App\Http\Controllers\Api\PackController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CategoryController;

Route::controller(AuthController::class)->group(function () {

    Route::prefix('/auth')->group(function () {
        Route::middleware('guest')->group(function () {
            Route::post('/register/store', 'register_store')->name('register.store');
            Route::post('/login/store', 'login_store')->name('login.store');
        });

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', 'logout')->name('logout');
        });
    });

});

Route::middleware('auth:sanctum')->group(function () {
    
    // Start Routes mains 
    Route::prefix('/mains')->group(function () {
        Route::controller(MainController::class)->group(function () {
            Route::get('/index', 'frontend_mains_index')->name('frontend.mains.index');
        });
    }); 
    // End Route mains

    // Start Routes blogs 
    Route::prefix('/blogs')->group(function () {
        Route::controller(BlogController::class)->group(function () {
            Route::get('/index', 'frontend_blogs_index')->name('frontend.blogs.index');
            Route::get('/show/{id}', 'frontend_blogs_show')->name('frontend.blogs.show');
        });
    }); 
    // End Route blogs

    // Start Routes packs 
    Route::prefix('/packs')->group(function () {
        Route::controller(PackController::class)->group(function () {
            Route::get('/index', 'frontend_packs_index')->name('frontend.packs.index');
            Route::get('/show/{id}', 'frontend_packs_show')->name('frontend.packs.show');
        });
    }); 
    // End Route packs

    // Start Routes users 
    Route::prefix('/users')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::get('/show', 'frontend_users_show')->name('frontend.users.show');
            Route::get('/edit', 'frontend_users_edit')->name('frontend.users.edit');
            Route::put('/update', 'frontend_users_update')->name('frontend.users.update');
        });
    }); 
    // End Route users

    // Start Routes faqs 
    Route::prefix('/faqs')->group(function () {
        Route::controller(FaqController::class)->group(function () {
            Route::get('/index', 'frontend_faqs_index')->name('frontend.faqs.index');
            Route::get('/show/{id}', 'frontend_faqs_show')->name('frontend.faqs.show');
        });
    }); 
    // End Route faqs
    // Start Routes orders 
    Route::prefix('/orders')->group(function () {
        Route::controller(OrderController::class)->group(function () {
            Route::get('/index', 'frontend_orders_index')->name('frontend.orders.index');
            Route::get('/show/{id}', 'frontend_orders_show')->name('frontend.orders.show');
        });
    }); 
    // End Route orders

    // Start Routes categories 
    Route::prefix('/categories')->group(function () {
        Route::controller(CategoryController::class)->group(function () {
            Route::get('/show/{id}', 'frontend_categories_show')->name('frontend.categories.show');
        });
    }); 
    // End Route categories

});
