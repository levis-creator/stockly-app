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
        Schema::table('product_tax_categories', function (Blueprint $table) {
            // Drop the global unique constraint on code
            $table->dropUnique(['code']);
            
            // Add a unique constraint on company_id + code combination
            $table->unique(['company_id', 'code'], 'product_tax_categories_company_code_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_tax_categories', function (Blueprint $table) {
            // Drop the company + code unique constraint
            $table->dropUnique('product_tax_categories_company_code_unique');
            
            // Restore the global unique constraint on code
            $table->unique('code');
        });
    }
};
