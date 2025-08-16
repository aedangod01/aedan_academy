<?php

use Illuminate\Support\Facades\Route;
use Modules\Customers\Http\Controllers\CustomerController;

Route::group(['middleware' => 'web'], function() {

Route::get('customer' , [CustomerController::class , 'index'])->name('customer');
Route::get('customer-create' , [CustomerController::class , 'create'])->name('customer.create');
Route::post('customer-store' , [CustomerController::class , 'store'])->name('customer.store');
Route::get('customer-edit/{id}' , [CustomerController::class , 'edit'])->name('customer.edit');
Route::post('customer-update/{customer}' , [CustomerController::class , 'update'])->name('customer.update');
Route::get('customer-delete/{id}' , [CustomerController::class , 'destroy'])->name('customer.destroy');
});