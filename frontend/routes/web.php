<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/produk', [PageController::class, 'index'])->name('produk.index');
Route::get('/serialnumber', [PageController::class, 'serialnumber'])->name('serialnuber.index');
Route::get('/joborder', [PageController::class, 'joborder'])->name('joborder.joborder');
Route::get('/vendor', [PageController::class, 'vendor'])->name('vendor.vendor');
