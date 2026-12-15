<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * A "groomer" IS the listing/business/profile — one entity, not split
     * into separate Groomer + Listing tables. (SKILL.md's repo-layout note
     * listed them as two models; consolidated here since every field in
     * PRD §8.1/§7.2/§7.3/§7.4 describes one profile, and a 1:1 join table
     * would just add a join with no distinct v1 behaviour. Logged in
     * HANDOFF_NOTES.md as a Wave 0 decision.)
     */
    public function up(): void
    {
        Schema::create('groomers', function (Blueprint $table) {
            $table->id();

            // Ownership (claim flow, PRD §7.3) — null until claimed.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Location (county/town hierarchy, PRD §7.1)
            $table->foreignId('county_id')->constrained()->restrictOnDelete();
            $table->foreignId('town_id')->nullable()->constrained()->nullOnDelete();

            // Identity
            $table->string('name');
            $table->string('slug')->unique();

            // Google Places seed data (PRD §8.1) — nullable because a
            // self-registered groomer (free "Add your business", §7.3) has
            // none of this.
            $table->string('google_place_id')->nullable()->unique();
            $table->string('formatted_address')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('google_rating', 4)->nullable();
            $table->unsignedInteger('google_review_count')->nullable();
            $table->string('google_business_status')->nullable(); // OPERATIONAL etc at seed time, not re-checked (PRD §8.5)
            $table->json('google_types')->nullable();
            $table->json('opening_hours')->nullable();

            // Owner-provided / claim-time data (PRD §8.1: "not available from
            // Google at all" — exact coverage, price list, services detail)
            $table->text('description')->nullable();
            $table->string('phone')->nullable(); // seeded from Google, overwritable by owner
            $table->string('website')->nullable();
            $table->string('email')->nullable(); // owner-provided only, Google Places doesn't give this
            $table->text('service_area_notes')->nullable(); // free-text coverage description
            $table->unsignedSmallInteger('service_radius_miles')->nullable();
            $table->json('services_offered')->nullable(); // full groom, puppy's first groom, de-shedding, nail trim, etc.
            $table->json('price_guide')->nullable(); // owner-entered, not scraped

            // Status & lifecycle
            $table->enum('status', ['unclaimed', 'claimed', 'pending_review', 'suspended'])->default('unclaimed');
            $table->enum('source', ['google_places_seed', 'self_registered'])->default('google_places_seed');
            $table->timestamp('seeded_at')->nullable(); // Wave 0 pull date, shown as "Listed via Google, as of [date]" (PRD §8.5)
            $table->timestamp('claimed_at')->nullable();
            $table->boolean('is_published')->default(true); // admin moderation kill-switch

            // Monetisation (PRD §7.4) — pricing/tiers not yet confirmed (§14 open item), schema only.
            $table->enum('tier', ['free', 'featured', 'video_premium'])->default('free');
            $table->timestamp('tier_expires_at')->nullable(); // mirrors subscription current_period_end, avoids a join on every listing-order query

            // SEO
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();

            $table->timestamps();
            $table->softDeletes(); // claim-dispute / incorrect-listing takedowns shouldn't hard-delete seed data

            $table->index(['county_id', 'status', 'is_published']);
            $table->index(['town_id', 'status', 'is_published']);
            $table->index('tier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groomers');
    }
};
