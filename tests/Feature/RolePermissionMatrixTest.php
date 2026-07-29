<?php

use App\Models\Company;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);
});

it('crée les 9 profils du cahier des charges', function () {
    expect(Role::pluck('name')->sort()->values()->all())->toBe([
        'Administrateur',
        'Auditeur',
        'Caissier',
        'Comptable',
        'Gestionnaire de Stock',
        'Responsable Entrepôt',
        'Responsable Magasin',
        'Super Administrateur',
        'Vendeur',
    ]);
});

it('déclare toute permission réellement contrôlée dans le code', function () {
    $used = [];

    foreach ([app_path(), resource_path('views')] as $root) {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));

        foreach ($files as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.php')) {
                continue;
            }

            preg_match_all("/can\(\s*'([^']+)'/", (string) file_get_contents($file->getPathname()), $matches);
            $used = array_merge($used, $matches[1]);
        }
    }

    // Garde-fou : si le scan ne trouve plus rien, le test ne vaut rien.
    expect(count(array_unique($used)))->toBeGreaterThan(40);

    $declared = RoleAndPermissionSeeder::allPermissions();
    $missing = array_values(array_diff(array_unique($used), $declared));

    expect($missing)->toBe([], 'Permissions contrôlées dans le code mais absentes du seeder : '.implode(', ', $missing));
});

it('donne à chaque profil accès au tableau de bord', function () {
    // La connexion redirige vers /dashboard : un profil sans cette permission
    // reçoit un 403 juste après login.
    foreach (Role::all() as $role) {
        expect($role->hasPermissionTo('voir tableau de bord'))
            ->toBeTrue("Le rôle {$role->name} ne peut pas accéder au tableau de bord.");
    }
});

it('laisse chaque profil ouvrir /dashboard après connexion', function () {
    $company = Company::factory()->create();

    foreach (Role::all() as $role) {
        $user = User::factory()->create(['company_id' => $company->id]);
        $user->assignRole($role);

        $this->actingAs($user->fresh())
            ->get('/dashboard')
            ->assertOk();
    }
});

it('réserve la gestion des entreprises au super administrateur', function () {
    $holders = Role::all()
        ->filter(fn (Role $role) => $role->hasPermissionTo('gérer entreprises'))
        ->pluck('name')
        ->values()
        ->all();

    expect($holders)->toBe(['Super Administrateur']);
});

it('ne donne aucune permission d’écriture à l’auditeur', function () {
    $writes = Role::findByName('Auditeur')
        ->permissions
        ->pluck('name')
        ->reject(fn (string $name) => str_starts_with($name, 'voir ')
            || $name === 'exporter données'
            || $name === 'exporter rapports')
        ->values()
        ->all();

    expect($writes)->toBe([]);
});

it('n’attribue que des permissions existantes', function () {
    $declared = Permission::pluck('name')->all();

    foreach (RoleAndPermissionSeeder::roleMatrix() as $role => $permissions) {
        $unknown = array_values(array_diff($permissions, $declared));
        expect($unknown)->toBe([], "Rôle {$role} : permissions inconnues ".implode(', ', $unknown));
    }
});

it('sépare les tâches sensibles entre profils opérationnels', function () {
    // Un caissier ne doit pas pouvoir annuler une vente ni voir les marges.
    $cashier = Role::findByName('Caissier');
    expect($cashier->hasPermissionTo('annuler ventes'))->toBeFalse();
    expect($cashier->hasPermissionTo('voir marges'))->toBeFalse();

    // Un gestionnaire de stock ne valide pas ses propres inventaires.
    $stockManager = Role::findByName('Gestionnaire de Stock');
    expect($stockManager->hasPermissionTo('créer inventaires'))->toBeTrue();
    expect($stockManager->hasPermissionTo('valider inventaires'))->toBeFalse();

    // Un comptable n’écrit jamais sur le stock.
    $accountant = Role::findByName('Comptable');
    expect($accountant->hasPermissionTo('ajuster stock'))->toBeFalse();
    expect($accountant->hasPermissionTo('créer mouvements de stock'))->toBeFalse();
});
