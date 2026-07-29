<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Crée un compte de test par profil du cahier des charges (§ 7.1 à 7.9),
 * plus les comptes administrateurs nommés.
 *
 * Ces comptes utilisent des mots de passe connus : le seeder refuse donc de
 * s'exécuter en production, sauf `ALLOW_DEMO_USERS_IN_PRODUCTION=true`.
 *
 * Idempotent : relancer le seeder resynchronise rôle, magasin, statut et
 * mot de passe de chaque compte.
 */
class ProfileUserSeeder extends Seeder
{
    /**
     * Comptes administrateurs nommés (mot de passe explicite).
     *
     * @return list<array{email: string, password: string, role: string, first_name: string, last_name: string, store_code: string}>
     */
    private function namedAdmins(): array
    {
        return [
            [
                'email' => 'codianselme@gmail.com',
                'password' => 'codianselme@gmail.com',
                'role' => 'Super Administrateur',
                'first_name' => 'Anselme',
                'last_name' => 'Codjia',
                'store_code' => 'BP-001',
            ],
        ];
    }

    /**
     * Un utilisateur de test par profil.
     *
     * @return list<array{email: string, role: string, first_name: string, last_name: string, store_code: string}>
     */
    private function profileUsers(): array
    {
        return [
            ['email' => 'super-admin@demo.geststock.com', 'role' => 'Super Administrateur', 'first_name' => 'Test', 'last_name' => 'Super Administrateur', 'store_code' => 'BP-001'],
            ['email' => 'admin@demo.geststock.com', 'role' => 'Administrateur', 'first_name' => 'Test', 'last_name' => 'Admin Entreprise', 'store_code' => 'BP-001'],
            ['email' => 'store-manager@demo.geststock.com', 'role' => 'Responsable Magasin', 'first_name' => 'Test', 'last_name' => 'Responsable Magasin', 'store_code' => 'BP-001'],
            ['email' => 'warehouse-manager@demo.geststock.com', 'role' => 'Responsable Entrepôt', 'first_name' => 'Test', 'last_name' => 'Responsable Entrepôt', 'store_code' => 'EW-001'],
            ['email' => 'cashier@demo.geststock.com', 'role' => 'Caissier', 'first_name' => 'Test', 'last_name' => 'Caissier', 'store_code' => 'BP-001'],
            ['email' => 'salesperson@demo.geststock.com', 'role' => 'Vendeur', 'first_name' => 'Test', 'last_name' => 'Vendeur', 'store_code' => 'PV-002'],
            ['email' => 'stock-manager@demo.geststock.com', 'role' => 'Gestionnaire de Stock', 'first_name' => 'Test', 'last_name' => 'Gestionnaire Stock', 'store_code' => 'EW-001'],
            ['email' => 'accountant@demo.geststock.com', 'role' => 'Comptable', 'first_name' => 'Test', 'last_name' => 'Comptable', 'store_code' => 'BP-001'],
            ['email' => 'auditor@demo.geststock.com', 'role' => 'Auditeur', 'first_name' => 'Test', 'last_name' => 'Auditeur', 'store_code' => 'BP-001'],
        ];
    }

    public function run(): void
    {
        if (app()->environment('production') && ! env('ALLOW_DEMO_USERS_IN_PRODUCTION', false)) {
            $this->command?->warn('ProfileUserSeeder ignoré : mots de passe connus interdits en production.');

            return;
        }

        $company = Company::query()->orderBy('id')->first();

        if (! $company) {
            $this->command?->warn('ProfileUserSeeder ignoré : aucune entreprise en base.');

            return;
        }

        $stores = Store::where('company_id', $company->id)->pluck('id', 'code')->toArray();
        $fallbackStoreId = reset($stores) ?: null;
        $demoPassword = env('DEMO_USER_PASSWORD', 'password');

        foreach ($this->namedAdmins() as $spec) {
            $this->upsertUser($spec, $company->id, $stores, $fallbackStoreId, $spec['password']);
        }

        foreach ($this->profileUsers() as $spec) {
            $this->upsertUser($spec, $company->id, $stores, $fallbackStoreId, $demoPassword);
        }

        $this->command?->info('✅ '.(count($this->namedAdmins()) + count($this->profileUsers())).' comptes (1 par profil + admins nommés) prêts.');
    }

    /**
     * @param  array{email: string, role: string, first_name: string, last_name: string, store_code: string}  $spec
     * @param  array<string, int>  $stores
     */
    private function upsertUser(array $spec, int $companyId, array $stores, ?int $fallbackStoreId, string $password): void
    {
        $user = User::firstOrNew(['email' => $spec['email']]);

        $user->fill([
            'name' => trim($spec['first_name'].' '.$spec['last_name']),
            'first_name' => $spec['first_name'],
            'last_name' => $spec['last_name'],
            'password' => $password,
            'company_id' => $companyId,
            'store_id' => $stores[$spec['store_code']] ?? $fallbackStoreId,
            'is_active' => true,
        ]);

        // Hors #[Fillable] : doit être posé explicitement, sinon le middleware
        // `verified` bloque la connexion.
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->save();

        $user->syncRoles([$spec['role']]);
    }
}
