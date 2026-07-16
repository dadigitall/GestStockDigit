<?php

namespace App\Livewire\Pages\Support;

use Livewire\Component;

class Index extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $category = '';

    public string $message = '';

    public bool $submitted = false;

    public array $faqCategories = [];

    public function mount(): void
    {
        $this->faqCategories = [
            [
                'name' => 'Prise en main',
                'icon' => 'rocket',
                'items' => [
                    ['q' => 'Comment me connecter ?', 'r' => 'Rendez-vous sur la page de connexion, saisissez votre email et mot de passe. Si vous avez oublié votre mot de passe, utilisez le lien "Mot de passe oublié".'],
                    ['q' => 'Que faire après la première connexion ?', 'r' => 'Explorez le tableau de bord, vérifiez vos informations, parcourez les modules via le menu latéral. Consultez le guide utilisateur pour une prise en main complète.'],
                    ['q' => 'Comment changer ma langue ou ma devise ?', 'r' => 'Allez dans Paramètres → Général. Vous pouvez modifier la langue de l\'interface et la devise par défaut de votre entreprise.'],
                ],
            ],
            [
                'name' => 'Produits et stock',
                'icon' => 'package',
                'items' => [
                    ['q' => 'Comment créer un produit ?', 'r' => 'Menu → Produits → Nouveau produit. Remplissez les informations obligatoires (nom, prix, catégorie) et sauvegardez. Vous pouvez aussi ajouter des variantes et gérer les lots.'],
                    ['q' => 'Comment ajuster le stock ?', 'r' => 'Menu → Stocks → onglet Stock → cliquez sur "Ajuster" à côté du produit. Saisissez la nouvelle quantité et une justification. Un mouvement de stock sera créé.'],
                    ['q' => 'Pourquoi mon stock est négatif ?', 'r' => 'Le stock négatif peut être activé dans Paramètres → Stock & Finances. Vérifiez que les réceptions et ventes sont correctement enregistrées.'],
                    ['q' => 'Comment faire un inventaire ?', 'r' => 'Menu → Inventaires → Nouvel inventaire. Choisissez le type (général, partiel, par magasin), listez les produits avec leurs quantités physiques, puis validez les écarts.'],
                ],
            ],
            [
                'name' => 'Ventes et facturation',
                'icon' => 'shopping-cart',
                'items' => [
                    ['q' => 'Comment effectuer une vente au POS ?', 'r' => 'Menu → Point de vente. Ouvrez une caisse, scannez les produits ou recherchez-les, sélectionnez le mode de paiement, et confirmez la vente. Le stock est déduit automatiquement.'],
                    ['q' => 'Comment créer une facture ?', 'r' => 'Menu → Facturation → Nouvelle facture. Sélectionnez le client, ajoutez les articles, définissez les conditions de paiement et validez.'],
                    ['q' => 'Comment gérer les retours clients ?', 'r' => 'Menu → Retours clients. Recherchez la vente concernée, sélectionnez les articles à retourner, choisissez le type (retour/échange) et la méthode de remboursement.'],
                    ['q' => 'Comment imprimer un reçu ou une facture ?', 'r' => 'Chaque document (vente, facture, devis, BL) dispose d\'un bouton d\'impression. Utilisez-le pour générer un PDF ou imprimer directement.'],
                ],
            ],
            [
                'name' => 'Achats et approvisionnement',
                'icon' => 'truck',
                'items' => [
                    ['q' => 'Comment créer une commande fournisseur ?', 'r' => 'Menu → Achats → onglet Commandes → Nouvelle commande. Sélectionnez le fournisseur, ajoutez les produits et confirmez. La commande peut être créée depuis une réquisition.'],
                    ['q' => 'Comment réceptionner une commande ?', 'r' => 'Menu → Achats → onglet Réceptions. Sélectionnez la commande, saisissez les quantités reçues, les lots et dates d\'expiration si nécessaire. Le stock sera mis à jour.'],
                    ['q' => 'Comment retourner un article à un fournisseur ?', 'r' => 'Menu → Achats → onglet Retours fournisseurs. Sélectionnez la réception concernée, choisissez les articles et la quantité à retourner. Un avoir fournisseur sera créé.'],
                ],
            ],
            [
                'name' => 'Utilisateurs et permissions',
                'icon' => 'users',
                'items' => [
                    ['q' => 'Comment créer un utilisateur ?', 'r' => 'Menu → Utilisateurs → Nouvel utilisateur. Remplissez les informations et attribuez un rôle. L\'utilisateur recevra un email d\'invitation.'],
                    ['q' => 'Comment modifier les permissions d\'un rôle ?', 'r' => 'Menu → Rôles & Permissions. Sélectionnez le rôle à modifier et cochez/décochez les permissions souhaitées.'],
                    ['q' => 'Mon utilisateur ne voit pas certains menus', 'r' => 'Vérifiez les permissions du rôle attribué. Seuls les utilisateurs disposant des permissions nécessaires voient les menus correspondants.'],
                ],
            ],
            [
                'name' => 'Problèmes courants',
                'icon' => 'alert-circle',
                'items' => [
                    ['q' => 'La page ne charge pas correctement', 'r' => 'Essayez de vider le cache du navigateur (Ctrl+F5). Si le problème persiste, vérifiez que votre connexion internet est stable et contactez le support.'],
                    ['q' => 'Une erreur "403 Forbidden" apparaît', 'r' => 'Vous ne disposez pas des permissions nécessaires pour cette action. Contactez votre administrateur pour obtenir les droits d\'accès requis.'],
                    ['q' => 'Comment exporter des données ?', 'r' => 'Menu → Export de données. Choisissez le type de données (produits, clients, ventes...) et le format (CSV, Excel). Les rapports sont également exportables depuis le module Rapports.'],
                ],
            ],
        ];
    }

    public function submit(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'category' => 'required|string|in:bug,feature,question,other',
            'message' => 'required|string|min:10',
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.pages.support.index')
            ->layout('layouts.app', ['header' => 'Support']);
    }
}
