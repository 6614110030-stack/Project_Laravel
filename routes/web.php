<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register',[RegisterController::class,'showRegister'])->name('register');
Route::post('/register',[RegisterController::class,'Register']);
Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');

Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'checkLogin'])->name('authen');
Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');



Route::middleware(['auth.admin'])->group(function(){
    Route::get('/add-drink', [ProductsController::class, 'create'])->name('drinks.create');
    Route::post('/add-drink', [ProductsController::class, 'store'])->name('drinks.store');
    Route::get('/welcome', [AuthController::class, 'showLoginMember']);
    Route::get('/menu', [ProductsController::class, 'index'])->name('menu');
    Route::get('/products/search', [ProductsController::class, 'search'])->name('search');
    Route::get('/search', [ProductsController::class, 'searchProduct'])->name('Find.Product');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment/store', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/bill', [PaymentController::class, 'showBill'])->name('bill.show');
    Route::resource('drinks', ProductsController::class);
   

});



