<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/customers');
});

Route::get('/customers', function () {
    return view('customers');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/subscriptions', function () {
    return view('subscriptions');
});
