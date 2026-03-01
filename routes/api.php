<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PlanController;
use App\Http\Controllers\API\SubscriptionController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\InvoiceController;
use App\Http\Controllers\API\AdminController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Authentication
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (JWT)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | PLANS (User Access)
    |--------------------------------------------------------------------------
    */
    Route::get('/plans', [PlanController::class, 'index']);
    Route::get('/plans/{id}', [PlanController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | SUBSCRIPTIONS
    |--------------------------------------------------------------------------
    */
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::get('/my-subscription', [SubscriptionController::class, 'mySubscription']);

    /*
    |--------------------------------------------------------------------------
    | PAYMENT FLOW
    |--------------------------------------------------------------------------
    */
    Route::post('/subscription/{id}/order', [PaymentController::class, 'createOrder']);
    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment']);

    /*
    |--------------------------------------------------------------------------
    | INVOICES
    |--------------------------------------------------------------------------
    */
    Route::get('/invoice/{id}', [InvoiceController::class, 'download']);
    Route::post('/invoice/pay/{id}', [SubscriptionController::class, 'payInvoice']);
    Route::get('/my-invoices', [SubscriptionController::class, 'myInvoices']);

});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PLAN MANAGEMENT
    |--------------------------------------------------------------------------
    */
        Route::post('/plans', [PlanController::class, 'store']);
    Route::put('/plans/{id}', [PlanController::class, 'update']);
    Route::delete('/plans/{id}', [PlanController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | ANALYTICS
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/revenue/monthly', [AdminController::class, 'monthlyRevenue']);
    Route::get('/revenue/plan-wise', [AdminController::class, 'planWiseRevenue']);
    Route::get('/revenue', [AdminController::class, 'revenue']);
});