<?php

use App\Services\AuditService;

/**
 * Tests unitaires — logique pure de détection d'action d'audit (sans base de données).
 */
beforeEach(function () {
    $this->service = new AuditService;
});

test('un passage au statut annulé est détecté comme "cancelled"', function () {
    expect($this->service->detectAction(['status' => 'pending'], ['status' => 'cancelled']))->toBe('cancelled');
    expect($this->service->detectAction(['status' => 'completed'], ['status' => 'refunded']))->toBe('cancelled');
});

test('un passage à un statut de validation est détecté comme "validated"', function () {
    expect($this->service->detectAction(['status' => 'pending'], ['status' => 'completed']))->toBe('validated');
    expect($this->service->detectAction(['status' => 'draft'], ['status' => 'paid']))->toBe('validated');
    expect($this->service->detectAction(['status' => 'draft'], ['status' => 'approved']))->toBe('validated');
});

test('un passage au statut fermé est détecté comme "closed"', function () {
    expect($this->service->detectAction(['status' => 'open'], ['status' => 'closed']))->toBe('closed');
});

test('un statut inchangé ne déclenche pas d\'action de statut', function () {
    // même statut → on retombe sur la détection générique "updated"
    expect($this->service->detectAction(['status' => 'completed'], ['status' => 'completed']))->toBe('updated');
});

test('un changement de prix est détecté comme "price_changed"', function () {
    expect($this->service->detectAction(['sale_price' => 100], ['sale_price' => 120]))->toBe('price_changed');
    expect($this->service->detectAction(['purchase_price' => 50], ['purchase_price' => 55]))->toBe('price_changed');
});

test('un changement de stock est détecté comme "stock_adjusted"', function () {
    expect($this->service->detectAction(['stock_quantity' => 10], ['stock_quantity' => 8]))->toBe('stock_adjusted');
});

test('le statut a priorité sur le prix', function () {
    $result = $this->service->detectAction(
        ['status' => 'pending', 'sale_price' => 100],
        ['status' => 'completed', 'sale_price' => 120],
    );

    expect($result)->toBe('validated');
});

test('un changement quelconque retombe sur "updated"', function () {
    expect($this->service->detectAction(['name' => 'A'], ['name' => 'B']))->toBe('updated');
    expect($this->service->detectAction(['sale_price' => 100], ['sale_price' => 100]))->toBe('updated');
});
