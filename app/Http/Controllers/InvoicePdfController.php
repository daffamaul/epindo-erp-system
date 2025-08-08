<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use PDF;

class InvoicePdfController extends Controller
{
    public function download(Invoice $invoice)
    {
        $pdf = PDF::loadView('pdf.invoice', ['invoice' => $invoice]);
        return $pdf->download($invoice->invoice_number . '.pdf');
    }
}
