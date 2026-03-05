<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::view('/products/rose-midi-wrap', 'product-rose-wrap')->name('products.rose-wrap');
Route::view('/products/sky-pleated-maxi', 'product-sky-maxi')->name('products.sky-maxi');
Route::view('/products/noir-evening-slip', 'product-noir-slip')->name('products.noir-slip');
