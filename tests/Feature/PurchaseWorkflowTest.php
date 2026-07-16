<?php

use App\Livewire\Pages\Purchases\Index;
use App\Models\PurchaseRequisition;
use App\Models\Store;
use App\Models\User;
use Livewire\Livewire;

/**
 * Lot 6b — workflow des demandes d'achat : séparation des tâches + transitions contrôlées.
 */
function submittedRequisition(User $requester): PurchaseRequisition
{
    $store = Store::factory()->create(['company_id' => $requester->company_id]);

    return PurchaseRequisition::create([
        'company_id' => $requester->company_id,
        'store_id' => $store->id,
        'requested_by' => $requester->id,
        'reference' => 'DA-001',
        'status' => 'submitted',
    ]);
}

test('on ne peut pas approuver sa propre demande', function () {
    $requester = userWithPermissions(['view purchases', 'approve purchases']);
    $req = submittedRequisition($requester);

    Livewire::actingAs($requester)->test(Index::class)
        ->call('approveRequisition', $req->id);

    expect($req->fresh()->status)->toBe('submitted'); // non approuvée
});

test('un tiers approuve, puis une seconde approbation est bloquée', function () {
    $requester = userWithPermissions([]);
    $approver = userWithPermissions(['view purchases', 'approve purchases'], ['company_id' => $requester->company_id]);
    $req = submittedRequisition($requester);

    $component = Livewire::actingAs($approver)->test(Index::class);

    $component->call('approveRequisition', $req->id);
    expect($req->fresh()->status)->toBe('approved');

    // Rejouer sur une demande déjà approuvée : refusé.
    $component->call('approveRequisition', $req->id);
    expect($req->fresh()->approved_by)->toBe($approver->id); // inchangé
});
