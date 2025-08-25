<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    //
    public function createInvoice(Request $request)
    {
        $product = str_pad($request->product, 15); // must be 15 chars
        $quantity = str_pad($request->quantity, 3, '0', STR_PAD_LEFT);
        // Format unit price as simple integer (PIC S9(5))
        $unitPrice = str_pad($request->unit_price, 5, '0', STR_PAD_LEFT);

        $input = $product . $quantity . $unitPrice;
        file_put_contents(storage_path('app/input.txt'), $input);

        // Run COBOL program
        $result = shell_exec(base_path('cobol/invoice_processor') . ' 2>&1');
        
        // Log the result for debugging
        // Log::info('COBOL execution result: ' . $result);

        // Read result
        $output = file_get_contents(storage_path('app/output.txt'));

        return view('result', compact('output'));
    }
}
