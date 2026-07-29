<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Référentiel RBAC de la plateforme.
 *
 * Les 9 profils correspondent aux sections 7.1 à 7.9 du cahier des charges.
 * Les permissions sont regroupées par module ; la matrice ci-dessous est la
 * source de vérité : tout rôle est resynchronisé à chaque exécution
 * (`syncPermissions`), donc retirer une permission ici la retire en base.
 */
class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Toutes les permissions du système, groupées par module.
     *
     * @return array<string, list<string>>
     */
    public static function permissionGroups(): array
    {
        return [
            'dashboard' => ['voir tableau de bord'],
            'products' => ['voir produits', 'créer produits', 'modifier produits', 'supprimer produits'],
            'categories' => ['voir catégories', 'créer catégories', 'modifier catégories', 'supprimer catégories'],
            'stock' => ['voir stock', 'créer mouvements de stock', 'ajuster stock'],
            'sales' => ['voir ventes', 'créer ventes', 'annuler ventes'],
            'purchases' => ['voir achats', 'créer achats', 'approuver achats', 'réceptionner achats'],
            'invoices' => ['voir factures', 'créer factures', 'modifier factures', 'supprimer factures'],
            'customers' => ['voir clients', 'créer clients', 'modifier clients', 'supprimer clients'],
            'suppliers' => ['voir fournisseurs', 'créer fournisseurs', 'modifier fournisseurs', 'supprimer fournisseurs'],
            'stores' => ['voir magasins', 'créer magasins', 'modifier magasins', 'supprimer magasins'],
            'transfers' => ['voir transferts', 'créer transferts', 'approuver transferts'],
            'inventory' => ['voir inventaires', 'créer inventaires', 'valider inventaires'],
            'stock_losses' => ['voir pertes', 'créer pertes', 'approuver pertes'],
            'cash_register' => ['voir caisse', 'gérer caisse', 'ouvrir caisse', 'clôturer caisse'],
            'reports' => ['voir rapports', 'exporter rapports', 'voir rapports financiers', 'voir marges'],
            'administration' => ['gérer utilisateurs', 'gérer rôles', 'gérer paramètres', 'gérer entreprises'],
            'audit' => ['voir journal audit'],
            'quotations' => ['voir devis', 'créer devis', 'modifier devis', 'supprimer devis'],
            'orders' => ['voir commandes', 'créer commandes', 'modifier commandes', 'annuler commandes'],
            'delivery_notes' => ['voir bons de livraison', 'créer bons de livraison', 'modifier bons de livraison', 'supprimer bons de livraison'],
            'units' => ['voir unités', 'créer unités', 'modifier unités', 'supprimer unités'],
            'document_templates' => ['voir modèles de documents', 'créer modèles de documents', 'modifier modèles de documents', 'supprimer modèles de documents'],
            'alerts' => ['voir alertes'],
            'imports' => ['voir imports', 'importer données'],
            'exports' => ['voir exports', 'exporter données'],
            'returns' => ['voir retours', 'créer retours', 'approuver retours'],
            'price_tiers' => ['voir grilles tarifaires', 'créer grilles tarifaires', 'modifier grilles tarifaires', 'supprimer grilles tarifaires'],
            'promotions' => ['voir promotions', 'créer promotions', 'modifier promotions', 'supprimer promotions'],
            'coupons' => ['voir coupons', 'créer coupons', 'modifier coupons', 'supprimer coupons'],
            'sensitive' => ['modifier prix', 'appliquer remise exceptionnelle'],
        ];
    }

    /**
     * Liste à plat de toutes les permissions.
     *
     * @return list<string>
     */
    public static function allPermissions(): array
    {
        return array_merge(...array_values(static::permissionGroups()));
    }

    /**
     * Matrice rôle → permissions (cahier des charges § 7.1 à 7.9).
     *
     * @return array<string, list<string>>
     */
    public static function roleMatrix(): array
    {
        $all = static::allPermissions();

        return [
            // ─── 7.1 Super administrateur système ────────────────────────
            // Exploitant de la plateforme SaaS : seul profil habilité à
            // créer/gérer les entreprises clientes.
            'Super Administrateur' => $all,

            // ─── 7.2 Administrateur entreprise ───────────────────────────
            // Tout sur SON entreprise, mais pas la gestion du parc clients.
            'Administrateur' => array_values(array_diff($all, ['gérer entreprises'])),

            // ─── 7.3 Responsable magasin / boutique ──────────────────────
            // Stock local, validation des ventes, caisses, appro, rapports.
            'Responsable Magasin' => [
                'voir tableau de bord',
                'voir produits', 'créer produits', 'modifier produits',
                'voir catégories',
                'voir stock', 'créer mouvements de stock', 'ajuster stock',
                'voir ventes', 'créer ventes', 'annuler ventes',
                'voir achats', 'créer achats', 'réceptionner achats',
                'voir factures', 'créer factures', 'modifier factures',
                'voir clients', 'créer clients', 'modifier clients',
                'voir fournisseurs',
                'voir magasins',
                'voir transferts', 'créer transferts',
                'voir inventaires', 'créer inventaires',
                'voir pertes', 'créer pertes', 'approuver pertes',
                'voir caisse', 'gérer caisse', 'ouvrir caisse', 'clôturer caisse',
                'voir rapports', 'exporter rapports', 'voir marges',
                'voir devis', 'créer devis', 'modifier devis',
                'voir commandes', 'créer commandes', 'modifier commandes', 'annuler commandes',
                'voir bons de livraison', 'créer bons de livraison', 'modifier bons de livraison',
                'voir unités',
                'voir modèles de documents',
                'voir alertes',
                'voir exports', 'exporter données',
                'voir retours', 'créer retours', 'approuver retours',
                'voir grilles tarifaires', 'créer grilles tarifaires', 'modifier grilles tarifaires',
                'voir promotions', 'créer promotions', 'modifier promotions',
                'voir coupons', 'créer coupons', 'modifier coupons',
                'modifier prix', 'appliquer remise exceptionnelle',
            ],

            // ─── 7.4 Responsable entrepôt / dépôt ────────────────────────
            // Réception, transferts, stocks centraux, inventaires,
            // validation des sorties. Aucun accès ventes/caisse.
            'Responsable Entrepôt' => [
                'voir tableau de bord',
                'voir produits',
                'voir catégories',
                'voir stock', 'créer mouvements de stock', 'ajuster stock',
                'voir achats', 'créer achats', 'approuver achats', 'réceptionner achats',
                'voir fournisseurs',
                'voir magasins',
                'voir transferts', 'créer transferts', 'approuver transferts',
                'voir inventaires', 'créer inventaires', 'valider inventaires',
                'voir pertes', 'créer pertes', 'approuver pertes',
                'voir bons de livraison', 'créer bons de livraison',
                'voir unités',
                'voir rapports', 'exporter rapports',
                'voir alertes',
                'voir exports', 'exporter données',
                'voir retours',
            ],

            // ─── 7.5 Caissier ────────────────────────────────────────────
            // Ventes, encaissement, reçus, clôture. Consultation limitée :
            // pas de marges, pas d'annulation de vente (réservée au
            // responsable magasin).
            'Caissier' => [
                'voir tableau de bord',
                'voir produits',
                'voir stock',
                'voir ventes', 'créer ventes',
                'voir clients', 'créer clients',
                'voir caisse', 'gérer caisse', 'ouvrir caisse', 'clôturer caisse',
                'voir retours', 'créer retours',
                'voir rapports',
            ],

            // ─── 7.6 Vendeur ─────────────────────────────────────────────
            // Devis, ventes selon autorisation, consultation du catalogue,
            // suivi de ses performances.
            'Vendeur' => [
                'voir tableau de bord',
                'voir produits',
                'voir stock',
                'voir ventes', 'créer ventes',
                'voir clients', 'créer clients', 'modifier clients',
                'voir devis', 'créer devis', 'modifier devis',
                'voir commandes', 'créer commandes',
                'voir bons de livraison',
                'voir grilles tarifaires',
                'voir promotions',
                'voir coupons',
                'voir rapports',
            ],

            // ─── 7.7 Gestionnaire de stock ───────────────────────────────
            // Mouvements, transferts, ajustements, inventaires, alertes.
            // Ne valide pas ses propres inventaires (séparation des tâches).
            'Gestionnaire de Stock' => [
                'voir tableau de bord',
                'voir produits',
                'voir catégories',
                'voir stock', 'créer mouvements de stock', 'ajuster stock',
                'voir transferts', 'créer transferts',
                'voir inventaires', 'créer inventaires',
                'voir pertes', 'créer pertes',
                'voir fournisseurs',
                'voir magasins',
                'voir achats',
                'voir unités',
                'voir rapports', 'exporter rapports',
                'voir exports', 'exporter données',
                'voir alertes',
            ],

            // ─── 7.8 Comptable ───────────────────────────────────────────
            // Factures, paiements, dettes clients/fournisseurs, exports
            // comptables. Aucune écriture sur le stock.
            'Comptable' => [
                'voir tableau de bord',
                'voir produits',
                'voir stock',
                'voir ventes',
                'voir achats',
                'voir factures', 'créer factures', 'modifier factures',
                'voir clients',
                'voir fournisseurs',
                'voir magasins',
                'voir caisse',
                'voir devis',
                'voir commandes',
                'voir bons de livraison',
                'voir retours',
                'voir rapports financiers', 'voir marges',
                'voir rapports', 'exporter rapports',
                'voir exports', 'exporter données',
                'voir modèles de documents',
            ],

            // ─── 7.9 Auditeur ────────────────────────────────────────────
            // Lecture seule intégrale + journaux d'activité. Aucune
            // permission d'écriture, par construction.
            'Auditeur' => array_values(array_filter(
                $all,
                fn (string $permission) => str_starts_with($permission, 'voir ')
                    || $permission === 'exporter données'
                    || $permission === 'exporter rapports'
            )),
        ];
    }

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (static::allPermissions() as $permission) {
            Permission::findOrCreate($permission);
        }

        foreach (static::roleMatrix() as $name => $rolePermissions) {
            Role::findOrCreate($name)->syncPermissions($rolePermissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
