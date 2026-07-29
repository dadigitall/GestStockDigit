<?php

use App\Livewire\Pages\Transfers\Index;
use App\Models\Product;
use App\Models\Store;
use App\Models\Transfer;
use App\Models\TransferItem;
use Livewire\Livewire;

/**
 * Lot 2 (R7 + R4) — expédition de transfert bornée et idempotente.
 */
function preparedTransfer(int $productStock, float $requested): array
{
    $user = userWithPermissions(['voir transferts', 'créer transferts']);
    $source = Store::factory()->create(['company_id' => $user->company_id]);
    $dest = Store::factory()->create(['company_id' => $user->company_id]);
    $user->update(['store_id' => $source->id]);

    $product = Product::factory()->create([
        'company_id' => $user->company_id,
        'stock_quantity' => $productStock,
    ]);

    $transfer = Transfer::create([
        'company_id' => $user->company_id,
        'reference' => 'TR-001',
        'source_store_id' => $source->id,
        'destination_store_id' => $dest->id,
        'status' => 'prepared',
    ]);

    $item = TransferItem::create([
        'transfer_id' => $transfer->id,
        'product_id' => $product->id,
        'quantity_requested' => $requested,
    ]);

    return [$user, $product, $transfer, $item];
}

test('expédition bornée à la quantité demandée', function () {
    [$user, $product, $transfer, $item] = preparedTransfer(productStock: 50, requested: 10);

    Livewire::actingAs($user)->test(Index::class)
        ->set('shipTransferId', $transfer->id)
        ->set('shipItems', [$item->id => [
            'id' => $item->id,
            'product_id' => $product->id,
            'quantity_requested' => 10,
            'quantity_shipped' => 100, // tentative de sur-expédition
        ]])
        ->call('saveShip');

    // Borné à 10, pas 100.
    expect((float) $item->fresh()->quantity_shipped)->toBe(10.0);
    expect((float) $product->fresh()->stock_quantity)->toBe(40.0);
    expect((float) $product->fresh()->transit_stock)->toBe(10.0);
});

test('expédition refusée si stock insuffisant (pas de stock négatif)', function () {
    [$user, $product, $transfer, $item] = preparedTransfer(productStock: 5, requested: 10);

    Livewire::actingAs($user)->test(Index::class)
        ->set('shipTransferId', $transfer->id)
        ->set('shipItems', [$item->id => [
            'id' => $item->id,
            'product_id' => $product->id,
            'quantity_requested' => 10,
            'quantity_shipped' => 10,
        ]])
        ->call('saveShip');

    // Rollback complet : rien n'a bougé, transfert toujours préparé.
    expect((float) $product->fresh()->stock_quantity)->toBe(5.0);
    expect((float) $product->fresh()->transit_stock)->toBe(0.0);
    expect($transfer->fresh()->status)->toBe('prepared');
});

test('double expédition bloquée (idempotence)', function () {
    [$user, $product, $transfer, $item] = preparedTransfer(productStock: 50, requested: 10);

    $component = Livewire::actingAs($user)->test(Index::class)
        ->set('shipTransferId', $transfer->id)
        ->set('shipItems', [$item->id => [
            'id' => $item->id,
            'product_id' => $product->id,
            'quantity_requested' => 10,
            'quantity_shipped' => 10,
        ]]);

    $component->call('saveShip'); // 1re : stock 50 -> 40
    // Re-tentative sur un transfert désormais "shipped".
    $component->set('shipTransferId', $transfer->id)
        ->set('shipItems', [$item->id => [
            'id' => $item->id,
            'product_id' => $product->id,
            'quantity_requested' => 10,
            'quantity_shipped' => 10,
        ]])
        ->call('saveShip');

    // Le stock n'a été décrémenté qu'une fois.
    expect((float) $product->fresh()->stock_quantity)->toBe(40.0);
});
