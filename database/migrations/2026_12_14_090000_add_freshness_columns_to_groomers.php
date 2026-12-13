<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('groomers', function (Blueprint $table) {
            // When the Google rating/count/status were last refreshed (falls back to seeded_at for display).
            $table->timestamp('google_synced_at')->nullable()->after('seeded_at');
            // When the owner last saved their own details (shown as "Updated by owner").
            $table->timestamp('owner_updated_at')->nullable()->after('claimed_at');
        });
    }

    public function down(): void
    {
        Schema::table('groomers', function (Blueprint $table) {
            $table->dropColumn(['google_synced_at', 'owner_updated_at']);
        });
    }
};
