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
        Schema::table('product_branch_prices', function (Blueprint $table) {
            $table->enum('price_type', ['standard', 'seasonal', 'promotional', 'clearance'])->default('standard')->after('effective_from');
            $table->timestamp('effective_to')->nullable()->after('price_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_branch_prices', function (Blueprint $table) {
            $table->dropColumn(['price_type', 'effective_to']);
        });
    }
};
