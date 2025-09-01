<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarApiController;
use App\Http\Controllers\Api\CarCategoryApiController;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\DriverApiController;
use App\Http\Controllers\Api\PaymentApiController;
use App\Http\Controllers\Api\DriverAssignmentApiController;
use App\Http\Controllers\Api\CarExpenseApiController;
use App\Http\Controllers\Api\DriverPaymentApiController;
use App\Http\Controllers\Api\ExpenseApiController;
use App\Http\Controllers\Api\CarUserApiController;
use App\Http\Controllers\Api\InvoiceApiController;
use App\Http\Controllers\Api\DashboardController;

use App\Http\Controllers\Api\ProfitController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::apiResources(['cars'=>CarApiController::class]);

Route::apiResource('car-users', CarUserApiController::class);
Route::apiResource('cars', CarApiController::class);
Route::apiResource('car-categories', CarCategoryApiController::class);
Route::apiResource('customers', CustomerApiController::class);
Route::apiResource('bookings', BookingApiController::class);
Route::apiResource('drivers', DriverApiController::class);
Route::apiResource('payments', PaymentApiController::class);
Route::apiResource('driver-assignments', DriverAssignmentApiController::class);
Route::apiResource('car-expenses', CarExpenseApiController::class);
Route::apiResource('driver-payments', DriverPaymentApiController::class);
Route::apiResource('expenses', ExpenseApiController::class);
Route::apiResource('car-users', CarUserApiController::class);


Route::post('/bookings/{id}/confirm', [BookingApiController::class, 'confirm']);
Route::post('/bookings/{id}/cancel', [BookingApiController::class, 'cancel']);

Route::post('/bookings/{id}/confirm', [BookingApiController::class, 'confirm']);
Route::post('/bookings/{id}/cancel', [BookingApiController::class, 'cancel']);


Route::post('/available-cars', [CarApiController::class, 'availableCars']);

Route::get('/bookings/{id}/invoice', [InvoiceApiController::class, 'bookingInvoice']);

Route::put('/payments/{id}/refund', [PaymentApiController::class, 'refund']);

Route::get('/dashboard', [DashboardController::class, 'summary']);


Route::get('/profit-summary', [ProfitController::class, 'summary']);
