<?php

use App\Services\AuditService;

/**
 * Tests unitaires — nettoyage récursif des champs sensibles avant journalisation.
 */
function sanitize(array $values): ?array
{
    $service = new AuditService;
    $method = new ReflectionMethod($service, 'sanitize');
    $method->setAccessible(true);

    return $method->invoke($service, $values);
}

test('les champs sensibles de premier niveau sont retirés', function () {
    $clean = sanitize([
        'name' => 'Jean',
        'password' => 'secret',
        'remember_token' => 'abc',
        'two_factor_recovery_codes' => '[...]',
        'api_token' => 'xyz',
    ]);

    expect($clean)->toBe(['name' => 'Jean']);
});

test('les champs sensibles imbriqués sont retirés récursivement', function () {
    $clean = sanitize([
        'user' => [
            'email' => 'a@b.c',
            'password' => 'secret',
            'meta' => ['token' => 'zzz', 'lang' => 'fr'],
        ],
    ]);

    expect($clean)->toBe([
        'user' => [
            'email' => 'a@b.c',
            'meta' => ['lang' => 'fr'],
        ],
    ]);
});
