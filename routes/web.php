<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.dashboard');
})->name('dashboard');

Route::get('/home', function () {
    return view('page.home');
})->name('home');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/mahasiswa', function () {
    return view('page.mahasiswa');
})->name('mahasiswa');

Route::get('/dosen', function () {
    return view('page.dosen');
})->name('dosen');

Route::get('/contact', function () {
    return view('page.contact');
})->name('contact');