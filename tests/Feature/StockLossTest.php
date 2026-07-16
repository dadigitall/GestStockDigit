<?php

use App\Livewire\Pages\StockLosses\Index;
use App\Models\Product;
use App\Models\StockLoss;
use App\Models\StockMovement;
use App\Models\Store;
use Livewire\Livewire;

/**
 * Lot 2b — approbation de perte : idempotente, décrémente le stock global, scopée tenant.
 */
function pendingLoss(float $stock, float $qty): array
{
    $user = userWithPermissions(['view stock losses', 'create stock losses', 'approve stock losses']);
    $store = Store::factory()->create(['company_id' => $user->company_id]);
    $user->update(['store_id' => $store->id]);

    $product = Product::factory()->create([
        'company_id' => $user->company_id,
        'stock_quantity' => $stock,
    ]);

    $loss = StockLoss::create([
        'company_id' => $user->company_id,
        'store_id' => $store->id,
        'user_id' => $user->id,
        'product_id' => $product->id,
        'reference' => 'PC-001',
        'loss_type' => 'breakage',
        'quantity' => $qty,
        'unit_price' => 500,
        'total_value' => 500 * $qty,
        'status' => 'pending',
    ]);

    return [$user, $product, $loss];
}

test('approuver une perte décrémente le stock global une seule fois (idempotence)', function () {
    [$user, $product, $loss] = pendingLoss(stock: 100, qty: 10);

    $component = Livewire::actingAs($user)->test(Index::class);

    $component->call('approve', $loss->id);
    expect((float) $product->fresh()->stock_quantity)->toBe(90.0);
    expect($loss->fresh()->status)->toBe('approved');

    // Rejouer l'approbation ne redécrémente pas.
    $component->call('approve', $loss->id);
    expect((float) $product->fresh()->stock_quantity)->toBe(90.0);
});

test('la perte crée un mouvement de stock négatif comptabilisé dans la valorisation', function () {
    [$user, $product, $loss] = pendingLoss(stock: 100, qty: 10);

    Livewire::actingAs($user)->test(Index::class)->call('approve', $loss->id);

    $movement = StockMovement::where('reference_id', $loss->id)
        ->where('reference_type', 'stock_loss')->first();

    expect($movement)->not->toBeNull();
    expect((float) $movement->quantity)->toBe(-10.0);
    expect($movement->type)->toBe('breakage');
});
