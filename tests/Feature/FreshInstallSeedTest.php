<?php

use App\Models\Company;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Ces tests couvrent le chemin d'une INSTALLATION NEUVE
 * (`migrate --seed` sur une base vide), qui n'était couvert par rien :
 * les gardes d'idempotence de DemoSeeder sautent toutes ses créations dès
 * qu'une base contient déjà des données, si bien qu'un bug ne s'y révélait
 * qu'en production, au premier déploiement.
 */
it('installe une base vierge de bout en bout', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Permission::count())->toBe(99)
        ->and(Role::count())->toBe(9)
        ->and(Company::count())->toBeGreaterThan(0)
        ->and(User::doesntHave('roles')->count())->toBe(0);
});

it('génère des références de vente uniques au seed', function () {
    $this->seed(DatabaseSeeder::class);

    $references = Sale::pluck('reference');

    expect($references)->not->toBeEmpty()
        ->and($references->unique()->count())->toBe($references->count());
});

it('incrémente la référence de vente par entreprise', function () {
    $a = Company::factory()->create();
    $b = Company::factory()->create();

    $first = Sale::generateReference($a->id);
    Sale::create([
        'company_id' => $a->id, 'reference' => $first, 'type' => 'retail',
        'status' => 'completed', 'subtotal' => 0, 'tax_amount' => 0, 'total' => 0,
    ]);
    $second = Sale::generateReference($a->id);

    expect($first)->toEndWith('000001')
        ->and($second)->toEndWith('000002')
        // Chaque entreprise a sa propre séquence.
        ->and(Sale::generateReference($b->id))->toEndWith('000001');
});

it('refuse de générer une référence sans entreprise résoluble', function () {
    // Contexte seeder / commande / job : pas d'utilisateur authentifié.
    // Laisser passer produirait « 000001 » à chaque appel, donc des doublons.
    expect(fn () => Sale::generateReference())
        ->toThrow(InvalidArgumentException::class);
});
