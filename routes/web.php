<?php

use Illuminate\Support\Facades\Route;
use Paradox\NepalAddress\Http\Controllers\AddressLookupController;

Route::get('/provinces', [AddressLookupController::class, 'provinces'])->name('provinces');
Route::get('/districts', [AddressLookupController::class, 'districts'])->name('districts');
Route::get('/municipalities', [AddressLookupController::class, 'municipalities'])->name('municipalities');
Route::get('/municipalities/{municipality}', [AddressLookupController::class, 'municipality'])->name('municipality');
