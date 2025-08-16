<?php

use Illuminate\Support\Facades\Route;
use Modules\CLasses\Http\Controllers\ClassController;


Route::group(['middleware' => 'web'], function() {
   
Route::get('class' , [ClassController::class , 'index'])->name('customer');
Route::get('class-create' , [ClassController::class , 'create'])->name('class.create');
Route::post('class-store' , [ClassController::class , 'store'])->name('class.store');
Route::get('class-edit/{id}' , [ClassController::class , 'edit'])->name('class.edit');
Route::post('class-update/{class}' , [ClassController::class , 'update'])->name(name: 'class.update');
Route::get('class-delete/{id}' , [ClassController::class , 'destroy'])->name('class.destroy');
});