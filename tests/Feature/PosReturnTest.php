<?php

use App\Livewire\Pages\Pos\Index;
use App\Models\CashRegister;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Store;
use Livewire\Livewire;

/**
 * Lot 2b — remboursement POS idempotent (pas de double remboursement / double restock).
 */
test('rembourser deux fois une vente ne rembourse et ne restocke qu\'une fois', function () {
    $user = userWithPermissions(['créer ventes', 'annuler ventes']);
    $store = Store::factory()->create(['company_id' => $user->company_id]);
    $user->update(['store_id' => $store->id]);

    CashRegister::create([
        'company_id' => $user->company_id,
        'store_id' => $store->id,
        'user_id' => $user->id,
        'name' => 'Caisse', 'status' => 'open',
        'initial_balance' => 100000, 'current_balance' => 100000, 'expected_balance' => 100000,
        'opened_at' => now(),
    ]);

    $product = Product::factory()->create(['company_id' => $user->company_id, 'stock_quantity' => 90]);

    $sale = Sale::create([
        'company_id' => $user->company_id,
        'store_id' => $store->id,
        'user_id' => $user->id,
        'reference' => 'VENTE-1',
        'type' => 'retail',
        'status' => 'completed',
        'subtotal' => 10000, 'tax_amount' => 0, 'discount' => 0, 'total' => 10000,
        'paid_amount' => 10000, 'change_amount' => 0, 'payment_method' => 'cash',
        'sold_at' => now(),
    ]);
    SaleItem::create([
        'sale_id' => $sale->id, 'product_id' => $product->id,
        'product_name' => $product->name, 'product_reference' => $product->reference,
        'unit' => 'piece', 'quantity' => 10, 'unit_price' => 1000, 'discount' => 0,
        'tax_rate' => 0, 'subtotal' => 10000,
    ]);

    $component = Livewire::actingAs($user)->test(Index::class);
    $component->call('returnSale', $sale->id);
    $component->call('returnSale', $sale->id); // rejoué

    expect(Sale::where('type', 'retail')->where('reference', 'like', 'RET-%')->count())->toBe(1);
    expect($sale->fresh()->status)->toBe('refunded');
    // Stock réintégré une seule fois : 90 + 10 = 100.
    expect((float) $product->fresh()->stock_quantity)->toBe(100.0);
});
