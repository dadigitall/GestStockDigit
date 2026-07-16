<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use Illuminate\View\View;

class PurchaseReceiptController extends Controller
{
    public function print(GoodsReceipt $goodsReceipt): View
    {
        abort_if($goodsReceipt->company_id !== auth()->user()->company_id, 403);

        $receipt = $goodsReceipt->load([
            'company',
            'supplier',
            'purchaseOrder',
            'store',
            'user',
            'items.product',
        ]);

        return view('purchases.receipt-print', compact('receipt'));
    }
}
