<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return 'Billing App Running';
});

Route::get('/invoices', [InvoiceController::class, 'index']);
Route::get('/invoice/create', [InvoiceController::class, 'create']);
Route::post('/invoice/store', [InvoiceController::class, 'store']);
