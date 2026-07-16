<?php

use App\Models\CashRegister;
use App\Models\Store;

/**
 * Lot 5 — caisse : l'écart ne compte que les espèces, pas de ré-ouverture d'un shift.
 */
function openRegisterModel(): array
{
    $user = userWithPermissions([]);
    $store = Store::factory()->create(['company_id' => $user->company_id]);

    $register = CashRegister::create([
        'company_id' => $user->company_id,
        'store_id' => $store->id,
        'name' => 'Caisse',
        'status' => 'open',
        'initial_balance' => 10000,
        'current_balance' => 10000,
        'expected_balance' => 10000,
        'opened_at' => now(),
    ]);

    return [$register, $user];
}

test('un encaissement non-espèces ne gonfle pas le fond de caisse attendu', function () {
    [$register, $user] = openRegisterModel();

    $register->addMovement([
        'user_id' => $user->id, 'type' => 'cash_sale', 'direction' => 'in',
        'amount' => 50000, 'payment_method' => 'mobile_money',
    ]);

    // expected_balance (cash physique) inchangé ; seul un paiement espèces l'affecte.
    expect((float) $register->fresh()->expected_balance)->toBe(10000.0);

    $register->addMovement([
        'user_id' => $user->id, 'type' => 'cash_sale', 'direction' => 'in',
        'amount' => 5000, 'payment_method' => 'cash',
    ]);

    expect((float) $register->fresh()->expected_balance)->toBe(15000.0);
});

test('ré-ouvrir une caisse déjà ouverte est rejeté (shift préservé)', function () {
    [$register, $user] = openRegisterModel();

    expect(fn () => $register->open(99999, $user->id))->toThrow(RuntimeException::class);

    expect((float) $register->fresh()->initial_balance)->toBe(10000.0);
});

test('fermer une caisse non ouverte est rejeté', function () {
    [$register, $user] = openRegisterModel();
    $register->update(['status' => 'closed']);

    expect(fn () => $register->close(10000, null, 'sig', $user->id))->toThrow(RuntimeException::class);
});
