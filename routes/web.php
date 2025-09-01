<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfitController;


//.....for car

use App\Http\Controllers\CarUserController;
use App\Http\Controllers\CarCategoryController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PaymentController;
//........for auto amount
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BookingReportController;
use App\Http\Controllers\DriverAssignmentController;
use App\Http\Controllers\CarExpenseController;
use App\Http\Controllers\DriverPaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AvailableCarController;
use App\Http\Controllers\InvoiceController;



Route::get('/home',function(){
    return view('pages.home');
});


//.....for car

Route::resource('car-users', CarUserController::class);

Route::resource('car-categories', CarCategoryController::class);
Route::get('car-categories/{id}/confirm', [CarCategoryController::class, 'confirm'])->name('car-categories.confirm');

Route::resource('cars', CarController::class);
Route::get('cars/confirm/{id}', [CarController::class, 'confirm'])->name('cars.confirm');

Route::resource('customers', CustomerController::class);
Route::get('customers/confirm/{id}', [CustomerController::class, 'confirm'])->name('customers.confirm');

Route::resource('bookings', BookingController::class);

Route::resource('drivers', DriverController::class);

Route::resource('payments', PaymentController::class);


//.......for booking report
Route::get('/reports/bookings', [BookingReportController::class, 'summary'])->name('reports.bookings');
Route::get('/customers/{customer}/bookings', [BookingController::class, 'customerBookings'])->name('customers.bookings');

Route::get('/bookings/{booking}/invoice', [InvoiceController::class, 'bookingInvoice'])->name('invoices.booking_invoice');

Route::resource('driver-assignments', DriverAssignmentController::class);

Route::resource('car-expenses', CarExpenseController::class);

Route::resource('driver-payments', DriverPaymentController::class);

Route::resource('expenses', ExpenseController::class);


Route::resource('notifications', NotificationController::class);

Route::get('/booking/confirm/{id}', [BookingController::class, 'confirmBooking'])->name('booking.confirm');
Route::get('/booking/cancel/{id}', [BookingController::class, 'cancelBooking'])->name('booking.cancel');


Route::get('/available-cars', [AvailableCarController::class, 'index'])->name('available-cars.index');
Route::post('/available-cars/filter', [AvailableCarController::class, 'filter'])->name('available-cars.filter');


Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/profit', [ProfitController::class, 'index'])->name('dashboard.profit');

Route::get('/get-booking-amount/{id}', [PaymentController::class, 'getBookingAmount']);
Route::put('/payments/{payment}/refund', [PaymentController::class, 'refund'])->name('payments.refund');