<?php

use Illuminate\Support\Facades\Route;

   Route::get('/', function () {
    return view('Tugas1.home');
   })->name('home');

   Route::get('/about', function () {
    return view('Tugas1.about');
   })->name('about');

   Route::get('/product', function () {
    return view('Tugas1.product');
   })->name('product');

   Route::get('/contact', function () {
    return view('Tugas1.contact');
   })->name('contact');
