<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class ResetStockReservations extends Command
{
    protected $signature = 'stock:reset-reservations {--company= : Limiter à une entreprise}';

    protected $description = 'Purge le stock réservé résiduel des paniers de vente en gros abandonnés';

    /**
     * reserved_stock est un compteur alimenté par l'état éphémère des paniers Livewire
     * (vente en gros). Un panier abandonné (onglet fermé, session perdue) laisse une
     * réservation orpheline qui s'accumule et bloque la vente. Faute de source de vérité
     * persistante des réservations actives, cette commande remet reserved_stock à 0.
     * À planifier hors heures d'ouverture.
     */
    public function handle(): int
    {
        $query = Product::where('reserved_stock', '!=', 0);

        if ($this->option('company')) {
            $query->where('company_id', (int) $this->option('company'));
        }

        $count = $query->update(['reserved_stock' => 0]);

        $this->info("Réservations de stock purgées : {$count} produit(s).");

        return self::SUCCESS;
    }
}
