<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShoperController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AddressController;

//basic register and login for standard user
Route::post('user/register', [UserController::class, 'register']);
Route::post('user/login', [UserController::class, 'login']);

//routes for user that can buys only
Route::group(['middleware' => ['auth:user']], function() {
    //user searching for products using tag
    Route::get('user/shop/search/{tag}' , [TagsController::class, 'search']);

    //CRUD system for the orders
    Route::post('user/order/{id}' , [OrderController::class, 'order']);
    Route::put('user/order/{id}/update' , [OrderController::class, 'update_order']);
    Route::delete('user/order/{id}/delete' , [OrderController::class, 'delete_order']);
    Route::get('user/order/' , [OrderController::class, 'show_order']);

    //CRUD system for user Address
    Route::get('user/address/' , [AddressController::class, 'index']);
    Route::get('user/address/{id}' , [AddressController::class, 'show']);
    Route::post('user/address/' , [AddressController::class, 'store']);
    Route::put('user/address/{id}' , [AddressController::class, 'update']);
    Route::delete('user/address/{id}' , [AddressController::class, 'destroy']);

    //buy you orders
    Route::post('user/buy/{id}' , [ProductController::class, 'buy_product']);

    //user register as a shopper
    Route::post('user/create_shop' , [ShoperController::class, 'register']);

    //for logging out the user
    Route::post('user/logout', [UserController::class, 'logout']);
});

//routes for users that are seller as well
Route::group(['middleware' => ['auth:user', 'isSeller']], function() {
    //CRUD system for products or the shopper
    Route::get('shopper/myProducts', [ProductController::class, 'getProducts']);
    Route::post('shopper/addProduct', [ProductController::class, 'addProduct']);
    Route::delete('shopper/deleteProduct/{id}', [ProductController::class, 'removeProduct']);
    Route::put('shopper/updateProduct/{id}', [ProductController::class, 'updateProduct']);

    //add tags to your product for searching
    Route::post('shopper/add_tag/{id}', [TagsController::class, 'add_tag_product']);
});

/*
  Just Do It ...
 -10
   (5)
 -3 -> studying
   (2)
 -5
    / program / repeat calculus /
*/
