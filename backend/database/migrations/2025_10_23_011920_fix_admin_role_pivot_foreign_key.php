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
        // First, let's check if the admin_role table exists and what columns it has
        if (Schema::hasTable('admin_role')) {
            // Drop the existing foreign key constraint
            Schema::table('admin_role', function (Blueprint $table) {
                $table->dropForeign(['role_id']);
            });
            
            // Rename the column from role_id to admin_role_id to match the expected naming
            Schema::table('admin_role', function (Blueprint $table) {
                $table->renameColumn('role_id', 'admin_role_id');
            });
            
            // Add the foreign key constraint back with the correct column name
            Schema::table('admin_role', function (Blueprint $table) {
                $table->foreign('admin_role_id')->references('id')->on('admin_roles')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('admin_role')) {
            // Drop the foreign key constraint
            Schema::table('admin_role', function (Blueprint $table) {
                $table->dropForeign(['admin_role_id']);
            });
            
            // Rename the column back
            Schema::table('admin_role', function (Blueprint $table) {
                $table->renameColumn('admin_role_id', 'role_id');
            });
            
            // Add the foreign key constraint back
            Schema::table('admin_role', function (Blueprint $table) {
                $table->foreign('role_id')->references('id')->on('admin_roles')->cascadeOnDelete();
            });
        }
    }
};