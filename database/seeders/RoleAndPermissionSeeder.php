<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ──────────────────────────────────────────────
        // 1. Définir toutes les permissions du système
        // ──────────────────────────────────────────────

        $permissions = [
            // Dashboard
            'view dashboard',

            // Produits
            'view products', 'create products', 'edit products', 'delete products',

            // Catégories
            'view categories', 'create categories', 'edit categories', 'delete categories',

            // Stocks
            'view stock', 'create stock movements', 'adjust stock',

            // Ventes (POS + Gros)
            'view sales', 'create sales', 'cancel sales',

            // Achats
            'view purchases', 'create purchases', 'approve purchases', 'receive purchases',

            // Factures
            'view invoices', 'create invoices', 'edit invoices', 'delete invoices',

            // Clients
            'view customers', 'create customers', 'edit customers', 'delete customers',

            // Fournisseurs
            'view suppliers', 'create suppliers', 'edit suppliers', 'delete suppliers',

            // Magasins / Dépôts / Entrepôts
            'view stores', 'create stores', 'edit stores', 'delete stores',

            // Transferts
            'view transfers', 'create transfers', 'approve transfers',

            // Inventaires
            'view inventory', 'create inventory', 'validate inventory',

            // Pertes et casses
            'view stock losses', 'create stock losses', 'approve stock losses',

            // Caisses
            'view cash register', 'manage cash register', 'close cash register',

            // Rapports
            'view reports', 'export reports',
            'view financial reports', 'view margins',

            // Utilisateurs et rôles
            'manage users', 'manage roles',

            // Paramètres
            'manage settings',

            // Entreprises
            'manage companies',

            // Journal d'audit
            'view audit log',

            // Devis
            'view quotations', 'create quotations', 'edit quotations', 'delete quotations',

            // Commandes clients
            'view orders', 'create orders', 'edit orders', 'cancel orders',

            // Bons de livraison
            'view delivery notes', 'create delivery notes', 'edit delivery notes', 'delete delivery notes',

            // Unités
            'view units', 'create units', 'edit units', 'delete units',

            // Modèles de documents
            'view document templates', 'create document templates', 'edit document templates', 'delete document templates',

            // Alertes
            'view alerts',

            // Import / Export
            'view imports', 'import data',
            'view exports', 'export data',

            // Retours
            'view returns', 'create returns', 'approve returns',

            // Grilles de prix
            'view price tiers', 'create price tiers', 'edit price tiers', 'delete price tiers',

            // Promotions
            'view promotions', 'create promotions', 'edit promotions', 'delete promotions',

            // Coupons
            'view coupons', 'create coupons', 'edit coupons', 'delete coupons',

            // Sensitive operations
            'modify prices',
            'apply exceptional discount',
            'open cash register',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // ──────────────────────────────────────────────
        // 2. Définir les rôles et leurs permissions
        // ──────────────────────────────────────────────

        $roles = [
            // ─── 7.1 Super Administrateur Système ───
            // Accès total à toutes les fonctionnalités
            'Super Admin' => Permission::all(),

            // ─── 7.2 Administrateur Entreprise ───
            // Gestion complète de l'entreprise
            'Admin' => Permission::all()->pluck('name')->toArray(),

            // ─── 7.3 Responsable Magasin / Boutique ───
            'Store Manager' => [
                'view dashboard',
                'view products', 'create products', 'edit products',
                'view stock', 'create stock movements', 'adjust stock',
                'view sales', 'create sales', 'cancel sales',
                'view customers', 'create customers', 'edit customers',
                'view purchases', 'create purchases', 'receive purchases',
                'view transfers', 'create transfers',
                'view inventory', 'create inventory',
                'view stock losses', 'create stock losses', 'approve stock losses',
                'view cash register', 'manage cash register', 'close cash register',
                'view quotations', 'create quotations',
                'view orders', 'create orders',
                'view delivery notes', 'create delivery notes',
                'view stores',
                'view returns', 'create returns',
                'view price tiers', 'create price tiers', 'edit price tiers',
                'view promotions', 'create promotions', 'edit promotions',
                'view coupons', 'create coupons', 'edit coupons',
                'view reports', 'export reports',
                'view alerts',
                'modify prices',
                'apply exceptional discount',
                'open cash register',
            ],

            // ─── 7.4 Responsable Entrepôt / Dépôt ───
            'Warehouse Manager' => [
                'view dashboard',
                'view products',
                'view stock', 'create stock movements', 'adjust stock',
                'view purchases', 'create purchases', 'approve purchases', 'receive purchases',
                'view suppliers',
                'view transfers', 'create transfers', 'approve transfers',
                'view inventory', 'create inventory', 'validate inventory',
                'view stock losses', 'create stock losses', 'approve stock losses',
                'view stores',
                'view reports',
                'view alerts',
            ],

            // ─── 7.5 Caissier ───
            'Cashier' => [
                'view products',
                'view stock',
                'view sales', 'create sales',
                'view customers', 'create customers',
                'view cash register', 'manage cash register', 'close cash register',
                'view reports',
            ],

            // ─── 7.6 Vendeur ───
            'Salesperson' => [
                'view products',
                'view stock',
                'view sales', 'create sales',
                'view customers', 'create customers',
                'view quotations', 'create quotations',
                'view reports',
            ],

            // ─── 7.7 Gestionnaire de Stock ───
            'Stock Manager' => [
                'view products',
                'view stock', 'create stock movements', 'adjust stock',
                'view transfers', 'create transfers',
                'view inventory', 'create inventory',
                'view stock losses', 'create stock losses',
                'view suppliers',
                'view reports', 'export reports',
                'view alerts',
                'view stores',
            ],

            // ─── 7.8 Comptable ───
            'Accountant' => [
                'view dashboard',
                'view products',
                'view stock',
                'view sales', 'view purchases',
                'view invoices', 'create invoices', 'edit invoices',
                'view customers', 'view suppliers',
                'view cash register',
                'view financial reports', 'view margins',
                'view reports', 'export reports',
            ],

            // ─── 7.9 Auditeur ───
            'Auditor' => [
                'view dashboard',
                'view products',
                'view stock',
                'view sales', 'view purchases',
                'view invoices',
                'view customers', 'view suppliers',
                'view financial reports', 'view margins',
                'view audit log',
                'view reports', 'export reports',
                'view alerts',
            ],
        ];

        foreach ($roles as $name => $rolePermissions) {
            $role = Role::findOrCreate($name);
            $role->syncPermissions($rolePermissions);
        }
    }
}
