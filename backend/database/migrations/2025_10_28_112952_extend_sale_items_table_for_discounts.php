<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->decimal('original_price', 10, 2)->after('unit_price');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('original_price');
            $table->decimal('cost_price', 10, 2)->default(0)->after('discount_amount');
            $table->decimal('profit_amount', 10, 2)->default(0)->after('cost_price');
            $table->uuid('applied_tier_id')->nullable()->after('profit_amount');
            
            $table->foreign('applied_tier_id')->references('id')->on('price_tiers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['applied_tier_id']);
            $table->dropColumn(['original_price', 'discount_amount', 'cost_price', 'profit_amount', 'applied_tier_id']);
        });
    }
};
