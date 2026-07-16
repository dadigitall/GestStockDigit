<?php

namespace App\Http\Controllers;

use App\Models\Quotation;

class QuotationPrintController extends Controller
{
    public function print(Quotation $quotation)
    {
        abort_if($quotation->company_id !== auth()->user()->company_id, 403);

        $quotation->load(['items', 'customer', 'company', 'user']);

        return view('quotations.print', compact('quotation'));
    }
}
