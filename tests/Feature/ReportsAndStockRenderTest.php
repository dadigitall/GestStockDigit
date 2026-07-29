<?php

use App\Livewire\Pages\Reports\Index as ReportsIndex;
use App\Livewire\Pages\Stock\Index as StockIndex;
use App\Models\Product;
use App\Models\Store;
use Livewire\Livewire;

/**
 * Lot 6d — les pages Rapports et Stock rendent sans erreur après le refactor N+1.
 */
test('la page Rapports (onglet analyse) rend sans erreur', function () {
    $user = userWithPermissions(['voir rapports', 'voir rapports financiers']);
    Store::factory()->create(['company_id' => $user->company_id]);
    Product::factory()->create(['company_id' => $user->company_id]);

    Livewire::actingAs($user)->test(ReportsIndex::class)
        ->call('changeTab', 'analysis')
        ->assertOk();
});

test('la page Stock (valorisation) rend sans erreur', function () {
    $user = userWithPermissions(['voir stock']);
    $store = Store::factory()->create(['company_id' => $user->company_id]);
    $product = Product::factory()->create(['company_id' => $user->company_id, 'purchase_price' => 500]);
    $product->stores()->attach($store->id, ['stock_quantity' => 10]);

    Livewire::actingAs($user)->test(StockIndex::class)->assertOk();
});
