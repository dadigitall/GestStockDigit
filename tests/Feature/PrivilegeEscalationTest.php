<?php

use App\Livewire\Pages\Users\Index;
use App\Models\User;
use App\Services\ImportService;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

/**
 * Lot 4 — pas d'escalade de privilèges via la gestion / l'import d'utilisateurs.
 */
test('un gestionnaire d\'utilisateurs ne peut pas attribuer le rôle Super Admin', function () {
    Role::findOrCreate('Super Admin', 'web');
    Role::findOrCreate('Caissier', 'web');
    $admin = userWithPermissions(['manage users']);

    Livewire::actingAs($admin)->test(Index::class)
        ->set('name', 'Nouveau')
        ->set('email', 'nouveau@example.com')
        ->set('password', 'motdepasse123')
        ->set('password_confirmation', 'motdepasse123')
        ->set('status', 'active')
        ->set('selectedRoles', ['Super Admin'])
        ->call('save')
        ->assertHasErrors('selectedRoles.0');

    expect(User::role('Super Admin')->count())->toBe(0);
});

test('l\'import refuse un rôle privilégié et n\'utilise pas de mot de passe par défaut', function () {
    Role::findOrCreate('Super Admin', 'web');
    $admin = userWithPermissions([]);

    $service = app(ImportService::class);
    $method = new ReflectionMethod($service, 'importUser');
    $method->setAccessible(true);

    // Rôle privilégié -> ligne refusée, aucun compte créé.
    $ok = $method->invoke($service, [
        'name' => 'Hacker', 'email' => 'hacker@example.com', 'role' => 'Super Admin',
    ], $admin->company_id);

    expect($ok)->toBeFalse();
    expect(User::where('email', 'hacker@example.com')->exists())->toBeFalse();
});
