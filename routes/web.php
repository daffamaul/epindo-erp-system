<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoicePdfController;

Route::get('/invoices/{invoice}/download-pdf', [InvoicePdfController::class, 'download'])->name('invoices.download-pdf');
