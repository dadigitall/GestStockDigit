<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/**
 * Traduit en français les noms des rôles et permissions Spatie.
 *
 * Le renommage se fait EN PLACE (UPDATE sur `name`), afin que les tables
 * pivot `model_has_roles`, `model_has_permissions` et `role_has_permissions`
 * — qui référencent des ID — restent valides. Créer de nouvelles lignes
 * françaises à la place ferait perdre à tous les utilisateurs leurs droits.
 */
return new class extends Migration
{
    /** @return array<string, string> */
    private function permissionMap(): array
    {
        return [
            'view dashboard' => 'voir tableau de bord',
            'view products' => 'voir produits',
            'create products' => 'créer produits',
            'edit products' => 'modifier produits',
            'delete products' => 'supprimer produits',
            'view categories' => 'voir catégories',
            'create categories' => 'créer catégories',
            'edit categories' => 'modifier catégories',
            'delete categories' => 'supprimer catégories',
            'view stock' => 'voir stock',
            'create stock movements' => 'créer mouvements de stock',
            'adjust stock' => 'ajuster stock',
            'view sales' => 'voir ventes',
            'create sales' => 'créer ventes',
            'cancel sales' => 'annuler ventes',
            'view purchases' => 'voir achats',
            'create purchases' => 'créer achats',
            'approve purchases' => 'approuver achats',
            'receive purchases' => 'réceptionner achats',
            'view invoices' => 'voir factures',
            'create invoices' => 'créer factures',
            'edit invoices' => 'modifier factures',
            'delete invoices' => 'supprimer factures',
            'view customers' => 'voir clients',
            'create customers' => 'créer clients',
            'edit customers' => 'modifier clients',
            'delete customers' => 'supprimer clients',
            'view suppliers' => 'voir fournisseurs',
            'create suppliers' => 'créer fournisseurs',
            'edit suppliers' => 'modifier fournisseurs',
            'delete suppliers' => 'supprimer fournisseurs',
            'view stores' => 'voir magasins',
            'create stores' => 'créer magasins',
            'edit stores' => 'modifier magasins',
            'delete stores' => 'supprimer magasins',
            'view transfers' => 'voir transferts',
            'create transfers' => 'créer transferts',
            'approve transfers' => 'approuver transferts',
            'view inventory' => 'voir inventaires',
            'create inventory' => 'créer inventaires',
            'validate inventory' => 'valider inventaires',
            'view stock losses' => 'voir pertes',
            'create stock losses' => 'créer pertes',
            'approve stock losses' => 'approuver pertes',
            'view cash register' => 'voir caisse',
            'manage cash register' => 'gérer caisse',
            'open cash register' => 'ouvrir caisse',
            'close cash register' => 'clôturer caisse',
            'view reports' => 'voir rapports',
            'export reports' => 'exporter rapports',
            'view financial reports' => 'voir rapports financiers',
            'view margins' => 'voir marges',
            'manage users' => 'gérer utilisateurs',
            'manage roles' => 'gérer rôles',
            'manage settings' => 'gérer paramètres',
            'manage companies' => 'gérer entreprises',
            'view audit log' => 'voir journal audit',
            'view quotations' => 'voir devis',
            'create quotations' => 'créer devis',
            'edit quotations' => 'modifier devis',
            'delete quotations' => 'supprimer devis',
            'view orders' => 'voir commandes',
            'create orders' => 'créer commandes',
            'edit orders' => 'modifier commandes',
            'cancel orders' => 'annuler commandes',
            'view delivery notes' => 'voir bons de livraison',
            'create delivery notes' => 'créer bons de livraison',
            'edit delivery notes' => 'modifier bons de livraison',
            'delete delivery notes' => 'supprimer bons de livraison',
            'view units' => 'voir unités',
            'create units' => 'créer unités',
            'edit units' => 'modifier unités',
            'delete units' => 'supprimer unités',
            'view document templates' => 'voir modèles de documents',
            'create document templates' => 'créer modèles de documents',
            'edit document templates' => 'modifier modèles de documents',
            'delete document templates' => 'supprimer modèles de documents',
            'view alerts' => 'voir alertes',
            'view imports' => 'voir imports',
            'import data' => 'importer données',
            'view exports' => 'voir exports',
            'export data' => 'exporter données',
            'view returns' => 'voir retours',
            'create returns' => 'créer retours',
            'approve returns' => 'approuver retours',
            'view price tiers' => 'voir grilles tarifaires',
            'create price tiers' => 'créer grilles tarifaires',
            'edit price tiers' => 'modifier grilles tarifaires',
            'delete price tiers' => 'supprimer grilles tarifaires',
            'view promotions' => 'voir promotions',
            'create promotions' => 'créer promotions',
            'edit promotions' => 'modifier promotions',
            'delete promotions' => 'supprimer promotions',
            'view coupons' => 'voir coupons',
            'create coupons' => 'créer coupons',
            'edit coupons' => 'modifier coupons',
            'delete coupons' => 'supprimer coupons',
            'modify prices' => 'modifier prix',
            'apply exceptional discount' => 'appliquer remise exceptionnelle',
        ];
    }

    /** @return array<string, string> */
    private function roleMap(): array
    {
        return [
            'Super Admin' => 'Super Administrateur',
            'Admin' => 'Administrateur',
            'Store Manager' => 'Responsable Magasin',
            'Warehouse Manager' => 'Responsable Entrepôt',
            'Cashier' => 'Caissier',
            'Salesperson' => 'Vendeur',
            'Stock Manager' => 'Gestionnaire de Stock',
            'Accountant' => 'Comptable',
            'Auditor' => 'Auditeur',
        ];
    }

    public function up(): void
    {
        $this->rename('permissions', $this->permissionMap());
        $this->rename('roles', $this->roleMap());

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        $this->rename('permissions', array_flip($this->permissionMap()));
        $this->rename('roles', array_flip($this->roleMap()));

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * @param  array<string, string>  $map
     */
    private function rename(string $table, array $map): void
    {
        foreach ($map as $from => $to) {
            // Si la cible existe déjà (migration rejouée, ou base déjà seedée
            // en français), on ne touche à rien : renommer créerait un doublon
            // sur l'index unique (name, guard_name).
            $targetExists = DB::table($table)->where('name', $to)->exists();

            if ($targetExists) {
                continue;
            }

            DB::table($table)->where('name', $from)->update(['name' => $to]);
        }
    }
};
