<?php

use App\Services\EmecfSyncService;
use Codianselme\LaraSygmef\Services\EmecfService;

/**
 * Tests unitaires — mapping taux de TVA → groupe de taxe MECeF (A=0%, B=18%).
 */
function mapTaxGroup(float $rate): string
{
    $service = new EmecfSyncService(Mockery::mock(EmecfService::class));
    $method = new ReflectionMethod($service, 'mapTaxGroup');
    $method->setAccessible(true);

    return $method->invoke($service, $rate);
}

test('un taux 0 (exonéré) est mappé sur le groupe A', function () {
    expect(mapTaxGroup(0))->toBe('A');
});

test('un taux 18 (standard Bénin) est mappé sur le groupe B', function () {
    expect(mapTaxGroup(18))->toBe('B');
});

test('un taux négatif ou inconnu retombe sur un groupe valide', function () {
    expect(mapTaxGroup(-5))->toBe('A');
    expect(mapTaxGroup(7))->toBe('B'); // défaut
});
