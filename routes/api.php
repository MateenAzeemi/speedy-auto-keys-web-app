<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LocksmithController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PartsVerificationController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\StripePaymentController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ShippingApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Define User Authentication
Route::post('/login', [AuthController::class, 'login']);
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/profile', [AuthController::class, 'saveProfile']);
Route::post('/update_address', [AuthController::class, 'update_address']);
Route::post('/check-profile', [AuthController::class, 'checkProfile']);
Route::get('/get-constant-data', [AuthController::class, 'constantdata']);


// Define the /products API endpoint
Route::get('/products', [ProductsController::class, 'products']);
Route::get('/makes', [ProductsController::class, 'getMakes']);
Route::get('/models', [ProductsController::class, 'getModels']);
Route::get('/years', [ProductsController::class, 'getYears']);
Route::get('/related-products', [ProductsController::class, 'getRelatedProducts']);


// Define the /locksmiths API endpoint
Route::get('/locksmiths', [LocksmithController::class, 'getAllLocksmiths']);
Route::get('/locksmiths/by-zip', [LocksmithController::class, 'getLocksmithsByZipCode']);
Route::get('/locksmiths/{id}', [LocksmithController::class, 'getLocksmithDetails']);


Route::post('/create-payment-intent', [StripePaymentController::class, 'createPaymentIntent']);
  
    //  Route::post('/add-to-cart', [OrderController::class, 'store']);
    //     Route::post('/appointments', [AppointmentController::class, 'store']);
Route::middleware('auth:api')->group(function () {
 
    Route::get('/order-history', [OrderController::class, 'index']);
  Route::post('/order-create', [OrderController::class, 'store']);
   Route::post('/update-profile', [AuthController::class, 'updateprofile']);
Route::delete('/delete-customer',[AuthController::class, 'deleteprofile']);
 
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::post('/parts-verification', [PartsVerificationController::class, 'store']);
});

// Shipping Routes
Route::get('/shippings', [ShippingApiController::class, 'index']);
Route::get('/shippings/{id}', [ShippingApiController::class, 'show']);
