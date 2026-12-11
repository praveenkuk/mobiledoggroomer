<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Photos (free: up to 3, Featured: up to 10) and the single <30s video
     * (Video Premium only) per PRD §7.4. Video is never stored locally —
     * `external_id`/`playback_url` point at Cloudflare Stream or Bunny
     * Stream (PRD §10); `path` is used for photos stored via the app's own
     * filesystem disk.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('groomer_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['photo', 'video']);
            $table->string('path')->nullable();          // photos: local/S3-style disk path
            $table->string('external_id')->nullable();    // video: Cloudflare Stream / Bunny Stream asset id
            $table->string('playback_url')->nullable();   // video: signed/public playback URL once ready
            $table->string('thumbnail_url')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unsignedSmallInteger('position')->default(0);
            $table->enum('status', ['pending_moderation', 'approved', 'rejected'])->default('pending_moderation');
            $table->string('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['groomer_id', 'type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
