<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The 25 launch counties confirmed at Wave 0 (PRD §6). This table is the
     * top level of the county -> town -> groomer URL/content hierarchy (PRD §7.1).
     */
    public function up(): void
    {
        Schema::create('counties', function (Blueprint $table) {
            $table->id();
            $table->string('name');            // e.g. "Kent", "City of Bristol", "Greater London"
            $table->string('slug')->unique();  // e.g. "kent" -> /kent/
            $table->unsignedInteger('listing_count')->default(0); // denormalised cache, refreshed by a scheduled/manual command
            $table->text('intro_copy')->nullable(); // SEO-facing county page intro, written at Wave 1/SEO Scaffolding Agent
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counties');
    }
};
