<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La référence de vente était unique GLOBALEMENT (numérotation partagée entre
     * entreprises + fuite du volume de ventes). On la rend unique PAR entreprise,
     * cohérent avec les autres documents (pertes, etc.).
     */
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropUnique('sales_reference_unique');
            $table->unique(['company_id', 'reference']);
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'reference']);
            $table->unique('reference');
        });
    }
};
