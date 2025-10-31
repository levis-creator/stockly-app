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
        Schema::table('admins', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('avatar_url')->nullable()->after('phone');
            $table->json('preferences')->nullable()->after('avatar_url');
            $table->timestamp('last_login_at')->nullable()->after('preferences');
            $table->string('timezone')->default('UTC')->after('last_login_at');
            $table->string('language')->default('en')->after('timezone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'avatar_url', 
                'preferences',
                'last_login_at',
                'timezone',
                'language'
            ]);
        });
    }
};
