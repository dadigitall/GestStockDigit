<?php

use App\Models\AuditLog;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

/**
 * Régression R8 — l'audit ne doit JAMAIS casser un flux métier.
 */
test('log ne lève pas et journalise sans company_id (auth non authentifiée)', function () {
    $log = app(AuditService::class)->log([
        'action' => 'failed_login',
        'module' => 'auth',
        'reason' => 'Tentative pour : inconnu@example.com',
    ]);

    expect($log)->toBeInstanceOf(AuditLog::class);
    expect($log->company_id)->toBeNull();

    assertDatabaseHas('audit_logs', [
        'action' => 'failed_login',
        'module' => 'auth',
        'company_id' => null,
    ]);
});

test('logAuthEvent failed_login renvoie un log de résultat failure sans company', function () {
    $log = app(AuditService::class)->logAuthEvent('failed_login', null, 'Tentative pour : x@y.z');

    expect($log)->toBeInstanceOf(AuditLog::class);
    expect($log->result)->toBe('failure');
    expect($log->company_id)->toBeNull();
});
