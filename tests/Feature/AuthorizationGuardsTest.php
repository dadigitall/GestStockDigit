<?php

/**
 * Lot 1a (R3) — les points d'accès sensibles exigent une permission.
 */
test('export refusé sans la permission export data', function () {
    $user = userWithPermissions([]); // aucune permission

    $this->actingAs($user)
        ->get('/exports/customers/csv')
        ->assertForbidden();
});

test('export autorisé avec la permission export data', function () {
    $user = userWithPermissions(['exporter données']);

    $this->actingAs($user)
        ->get('/exports/customers/csv')
        ->assertOk();
});

test('dashboard refusé sans la permission view dashboard', function () {
    $user = userWithPermissions([]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertForbidden();
});

test('rapports refusés sans la permission view reports', function () {
    $user = userWithPermissions([]);

    $this->actingAs($user)
        ->get('/reports')
        ->assertForbidden();
});
