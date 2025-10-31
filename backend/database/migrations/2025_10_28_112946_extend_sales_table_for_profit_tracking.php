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
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->after('total_amount');
            $table->decimal('total_discount', 10, 2)->default(0)->after('subtotal');
            $table->decimal('cost_total', 10, 2)->default(0)->after('total_discount');
            $table->decimal('profit_amount', 10, 2)->default(0)->after('cost_total');
            $table->decimal('profit_margin_percentage', 5, 2)->default(0)->after('profit_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'total_discount', 'cost_total', 'profit_amount', 'profit_margin_percentage']);
        });
    }
};
