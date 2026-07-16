<?php

use App\Livewire\Pages\Purchases\Index;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Store;
use App\Models\Supplier;
use Livewire\Livewire;

/**
 * Lot 2c — réception d'achat : bornée, idempotente, dette fournisseur proportionnelle.
 */
function receiptContext(): array
{
    $user = userWithPermissions(['view purchases', 'receive purchases']);
    $store = Store::factory()->create(['company_id' => $user->company_id]);
    $user->update(['store_id' => $store->id]);

    $supplier = Supplier::create(['company_id' => $user->company_id, 'name' => 'Fourn.', 'balance' => 0]);
    $product = Product::factory()->create(['company_id' => $user->company_id, 'stock_quantity' => 0]);

    $po = PurchaseOrder::create([
        'company_id' => $user->company_id,
        'supplier_id' => $supplier->id,
        'store_id' => $store->id,
        'user_id' => $user->id,
        'reference' => 'PO-001',
        'status' => 'sent',
        'total' => 10000,
    ]);
    $poItem = PurchaseOrderItem::create([
        'purchase_order_id' => $po->id,
        'product_id' => $product->id,
        'quantity' => 10,
        'unit_price' => 1000,
    ]);

    return [$user, $product, $po, $poItem, $supplier];
}

function receiptItems($poItem, float $accepted): array
{
    return [[
        'purchase_order_item_id' => $poItem->id,
        'product_id' => $poItem->product_id,
        'product_name' => 'x',
        'quantity_ordered' => $poItem->quantity,
        'quantity_accepted' => $accepted,
        'quantity_rejected' => 0,
        'lot_number' => '',
        'expiry_date' => '',
        'unit_cost' => 1000,
    ]];
}

test('réception bornée à la quantité commandée + dette = valeur reçue', function () {
    [$user, $product, $po, $poItem, $supplier] = receiptContext();

    Livewire::actingAs($user)->test(Index::class)
        ->set('receipt_purchase_order_id', $po->id)
        ->set('receipt_items', receiptItems($poItem, 999)) // tentative de sur-réception
        ->set('receipt_notes', '')
        ->call('saveReceipt');

    // Borné à 10 : stock 10, dette = 10 x 1000 = 10000 (pas 999000).
    expect((float) $product->fresh()->stock_quantity)->toBe(10.0);
    expect((float) $supplier->fresh()->balance)->toBe(10000.0);
    expect($po->fresh()->status)->toBe('received');
});

test('double réception bloquée (pas de double stock ni double dette)', function () {
    [$user, $product, $po, $poItem, $supplier] = receiptContext();

    $component = Livewire::actingAs($user)->test(Index::class)
        ->set('receipt_purchase_order_id', $po->id)
        ->set('receipt_items', receiptItems($poItem, 10))
        ->call('saveReceipt');

    // Rejoue sur une commande désormais "received".
    $component->set('receipt_purchase_order_id', $po->id)
        ->set('receipt_items', receiptItems($poItem, 10))
        ->call('saveReceipt');

    expect((float) $product->fresh()->stock_quantity)->toBe(10.0);
    expect((float) $supplier->fresh()->balance)->toBe(10000.0);
});
