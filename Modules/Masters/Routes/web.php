<?php

use Illuminate\Support\Facades\Route;
use Modules\Masters\Http\Controllers\MasterController;

Route::group(['middleware' => 'web'], function() {
   
Route::get('master' , [MasterController::class , 'index'])->name('customer');
Route::get('master-create' , [MasterController::class , 'create'])->name('master.create');
Route::post('master-store' , [MasterController::class , 'store'])->name('master.store');
Route::get('master-edit/{id}' , [MasterController::class , 'edit'])->name('master.edit');
Route::post('master-update/{master}' , [MasterController::class , 'update'])->name('master.update');
Route::get('master-delete/{id}' , [MasterController::class , 'destroy'])->name('master.destroy');
});