<?php

use App\Livewire\Pages\Pos\Index;
use App\Models\CashRegister;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Store;
use Livewire\Livewire;

/**
 * Lot 1b (R1) — les montants de vente sont recalculés côté serveur.
 * Un panier falsifié (prix/total à 0) ne doit jamais produire une vente gratuite.
 */
function posContext(): array
{
    $user = userWithPermissions(['create sales']);
    $store = Store::factory()->create(['company_id' => $user->company_id]);
    $user->update(['store_id' => $store->id]);

    CashRegister::create([
        'company_id' => $user->company_id,
        'store_id' => $store->id,
        'user_id' => $user->id,
        'name' => 'Caisse test',
        'status' => 'open',
        'initial_balance' => 0,
        'current_balance' => 0,
        'expected_balance' => 0,
        'opened_at' => now(),
    ]);

    $product = Product::factory()->create([
        'company_id' => $user->company_id,
        'sale_price' => 1000,
        'tax_rate' => 0,
        'stock_quantity' => 100,
    ]);

    return [$user, $product];
}

test('un panier avec prix falsifié à 0 mais payé au vrai prix enregistre le vrai montant', function () {
    [$user, $product] = posContext();

    Livewire::actingAs($user)->test(Index::class)
        ->set('cart', [[
            'id' => $product->id,
            'name' => 'FAUX',
            'reference' => 'FAUX',
            'price' => 0,      // falsifié
            'qty' => 2,
            'subtotal' => 0,   // falsifié
            'tax_rate' => 0,
            'stock' => 100,
        ]])
        ->set('subtotal', 0)   // falsifié
        ->set('taxAmount', 0)
        ->set('total', 0)      // falsifié
        ->set('paymentMethod', 'cash')
        ->set('paidAmount', 2000) // paie le vrai prix
        ->call('confirmSale');

    $sale = Sale::first();
    expect($sale)->not->toBeNull();
    expect((float) $sale->total)->toBe(2000.0);      // recalculé serveur, pas 0
    expect((float) $sale->items->first()->unit_price)->toBe(1000.0);
});

test('une vente dépassant le stock disponible est refusée (R6, pas de survente)', function () {
    [$user, $product] = posContext();
    $product->update(['stock_quantity' => 1]);

    Livewire::actingAs($user)->test(Index::class)
        ->set('cart', [[
            'id' => $product->id,
            'name' => $product->name,
            'reference' => $product->reference,
            'price' => 1000,
            'qty' => 5, // > stock (1)
            'subtotal' => 5000,
            'tax_rate' => 0,
            'stock' => 1,
        ]])
        ->set('paymentMethod', 'cash')
        ->set('paidAmount', 5000)
        ->call('confirmSale');

    expect(Sale::count())->toBe(0);
    expect((float) $product->fresh()->stock_quantity)->toBe(1.0); // inchangé
});

test('un panier falsifié à 0 payé 0 est refusé (pas de vente gratuite)', function () {
    [$user, $product] = posContext();

    Livewire::actingAs($user)->test(Index::class)
        ->set('cart', [[
            'id' => $product->id,
            'name' => 'FAUX',
            'reference' => 'FAUX',
            'price' => 0,
            'qty' => 2,
            'subtotal' => 0,
            'tax_rate' => 0,
            'stock' => 100,
        ]])
        ->set('subtotal', 0)
        ->set('taxAmount', 0)
        ->set('total', 0)
        ->set('paymentMethod', 'cash')
        ->set('paidAmount', 0)
        ->call('confirmSale');

    expect(Sale::count())->toBe(0); // refusé : payé (0) < total réel (2000)
});
