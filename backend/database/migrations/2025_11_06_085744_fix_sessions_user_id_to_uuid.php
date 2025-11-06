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
        // Drop foreign key constraint if it exists
        DB::statement('ALTER TABLE sessions DROP CONSTRAINT IF EXISTS sessions_user_id_foreign');
        
        // Drop the index if it exists
        DB::statement('DROP INDEX IF EXISTS sessions_user_id_index');
        
        // Drop the existing bigint user_id column
        DB::statement('ALTER TABLE sessions DROP COLUMN IF EXISTS user_id');
        
        // Add new UUID user_id column
        DB::statement('ALTER TABLE sessions ADD COLUMN user_id UUID');
        
        // Create index
        DB::statement('CREATE INDEX sessions_user_id_index ON sessions(user_id)');
        
        // Add foreign key constraint
        DB::statement('ALTER TABLE sessions ADD CONSTRAINT sessions_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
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
