<?php

use App\Models\Company;
use App\Models\Sale;
use App\Models\Store;

/**
 * Lot 6a — la référence de vente est séquentielle PAR entreprise et sans collision inter-tenant.
 */
function makeSale(Company $company, string $reference): Sale
{
    $store = Store::factory()->create(['company_id' => $company->id]);

    return Sale::create([
        'company_id' => $company->id,
        'store_id' => $store->id,
        'reference' => $reference,
        'type' => 'retail',
        'status' => 'completed',
        'total' => 1000,
        'sold_at' => now(),
    ]);
}

test('la numérotation des ventes est indépendante par entreprise', function () {
    $a = Company::factory()->create();
    $b = Company::factory()->create();

    makeSale($a, 'VENTE-'.now()->year.'-000001');

    // Entreprise A : la suivante est 000002.
    expect(Sale::generateReference($a->id))->toBe('VENTE-'.now()->year.'-000002');

    // Entreprise B (aucune vente) : repart à 000001.
    expect(Sale::generateReference($b->id))->toBe('VENTE-'.now()->year.'-000001');

    // Et la même référence peut coexister dans deux entreprises (unique par company).
    $sameRef = 'VENTE-'.now()->year.'-000001';
    makeSale($b, $sameRef);
    expect(Sale::where('reference', $sameRef)->count())->toBe(2);
});
