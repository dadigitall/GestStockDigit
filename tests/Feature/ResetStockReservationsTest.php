<?php

use App\Models\Company;
use App\Models\Product;

/**
 * Lot 6e — la commande purge le stock réservé résiduel (paniers abandonnés).
 */
test('stock:reset-reservations remet reserved_stock à 0', function () {
    $company = Company::factory()->create();
    $p1 = Product::factory()->create(['company_id' => $company->id, 'reserved_stock' => 7]);
    $p2 = Product::factory()->create(['company_id' => $company->id, 'reserved_stock' => 0]);

    $this->artisan('stock:reset-reservations')->assertSuccessful();

    expect((float) $p1->fresh()->reserved_stock)->toBe(0.0);
    expect((float) $p2->fresh()->reserved_stock)->toBe(0.0);
});

test('l\'option --company limite la purge à une entreprise', function () {
    $a = Company::factory()->create();
    $b = Company::factory()->create();
    $pa = Product::factory()->create(['company_id' => $a->id, 'reserved_stock' => 5]);
    $pb = Product::factory()->create(['company_id' => $b->id, 'reserved_stock' => 5]);

    $this->artisan('stock:reset-reservations', ['--company' => $a->id])->assertSuccessful();

    expect((float) $pa->fresh()->reserved_stock)->toBe(0.0);
    expect((float) $pb->fresh()->reserved_stock)->toBe(5.0); // intact
});
