<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Towns are the middle level of county -> town -> groomer (PRD §7.1).
     * Wave 0 seeded these from the anchor-town list used for the Google
     * Places discovery pull (data/groomers_25_counties_FINAL.csv,
     * source_town column) — not every UK town, just the anchor towns that
     * actually returned groomers, plus any town a claimed/self-registered
     * groomer adds later that isn't in that list yet.
     */
    public function up(): void
    {
        Schema::create('towns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('county_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug'); // unique within a county, not globally (e.g. "Richmond" exists in multiple counties)
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->unsignedInteger('listing_count')->default(0); // denormalised cache
            $table->text('intro_copy')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();

            $table->unique(['county_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('towns');
    }
};
