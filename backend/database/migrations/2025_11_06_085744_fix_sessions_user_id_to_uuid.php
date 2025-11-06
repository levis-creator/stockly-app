<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop foreign key constraint if it exists (foreignId() doesn't create one automatically)
        // Laravel names foreign keys as: {table}_{column}_foreign
        DB::statement('ALTER TABLE sessions DROP CONSTRAINT IF EXISTS sessions_user_id_foreign');
        
        Schema::table('sessions', function (Blueprint $table) {
            // Drop the existing bigint user_id column
            $table->dropColumn('user_id');
        });

        Schema::table('sessions', function (Blueprint $table) {
            // Add new UUID user_id column with index
            $table->uuid('user_id')->nullable()->index();
            
            // Add foreign key constraint referencing users.id
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the UUID foreign key constraint
        DB::statement('ALTER TABLE sessions DROP CONSTRAINT IF EXISTS sessions_user_id_foreign');
        
        Schema::table('sessions', function (Blueprint $table) {
            // Drop the UUID user_id column
            $table->dropColumn('user_id');
        });

        Schema::table('sessions', function (Blueprint $table) {
            // Restore the original bigint user_id column
            $table->foreignId('user_id')->nullable()->index();
        });
    }
};
