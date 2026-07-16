<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('supplier_returns', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('supplier_credit_notes', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('transfers', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('purchase_requisitions', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('goods_receipts', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('supplier_returns', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('supplier_credit_notes', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('transfers', fn (Blueprint $t) => $t->dropSoftDeletes());
    }
};
