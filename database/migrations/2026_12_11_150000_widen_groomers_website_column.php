<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// One seeded website URL (with long tracking parameters) is 300 characters,
// which MySQL rejects in a VARCHAR(255). SQLite doesn't enforce the limit,
// which is why this only showed up on the production MySQL database.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('groomers', function (Blueprint $table) {
            $table->text('website')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('groomers', function (Blueprint $table) {
            $table->string('website')->nullable()->change();
        });
    }
};
