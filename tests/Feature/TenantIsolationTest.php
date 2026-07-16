<?php

use App\Livewire\Pages\Quotations\Index;
use App\Models\Company;
use App\Models\Quotation;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

/**
 * Lot 1c (R2) — les actions par ID ne doivent jamais franchir la frontière d'entreprise.
 */
test('un devis d\'une autre entreprise ne peut pas être supprimé (IDOR)', function () {
    $userA = userWithPermissions(['view quotations']);
    $otherCompany = Company::factory()->create();
    $quotationB = Quotation::create([
        'company_id' => $otherCompany->id,
        'reference' => 'DV-B-001',
        'status' => 'draft',
        'total' => 5000,
    ]);

    expect(fn () => Livewire::actingAs($userA)->test(Index::class)->call('delete', $quotationB->id))
        ->toThrow(ModelNotFoundException::class);

    expect(Quotation::find($quotationB->id))->not->toBeNull(); // toujours présent
});

test('impression d\'un devis d\'une autre entreprise refusée (403)', function () {
    $userA = userWithPermissions([]);
    $otherCompany = Company::factory()->create();
    $quotationB = Quotation::create([
        'company_id' => $otherCompany->id,
        'reference' => 'DV-B-002',
        'status' => 'draft',
        'total' => 5000,
    ]);

    $this->actingAs($userA)
        ->get(route('quotations.print', $quotationB))
        ->assertForbidden();
});
