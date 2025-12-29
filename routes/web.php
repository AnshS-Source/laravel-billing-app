<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/invoices', function () {
    return view('invoices.index');
});

Route::get('/invoice/create', function () {
    return view('invoices.create');
});

Route::post('/invoice/store', function () {
    return redirect('/invoices');
});
