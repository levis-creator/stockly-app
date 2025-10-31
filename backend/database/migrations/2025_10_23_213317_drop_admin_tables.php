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
        // Drop admin-related tables
        Schema::dropIfExists('admin_settings');
        Schema::dropIfExists('admin_role');
        Schema::dropIfExists('admin_roles');
        Schema::dropIfExists('admins');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: We're not recreating these tables as they're no longer needed
        // If rollback is needed, the original migration files should be used
    }
};