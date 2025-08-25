<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return view('invoice');
});
Route::post('/generate-invoice', [InvoiceController::class, 'createInvoice']);
// Route::get('/invoice', function () {
//     return view('invoice');
// });