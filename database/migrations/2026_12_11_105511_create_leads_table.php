<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * A "request to book" submission (PRD §7.5). SKILL.md's model list named
     * this Lead and Booking as two separate models; consolidated into one
     * table here — v1 explicitly has no real calendar/slot-locking (PRD §3
     * non-goals), so a booking request and a lead are the same record with
     * the same fields and the same lifecycle. Logged in HANDOFF_NOTES.md.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('groomer_id')->constrained()->cascadeOnDelete();

            // Dog owner (not a site account — no auth required to submit)
            $table->string('owner_name');
            $table->string('owner_email')->nullable();
            $table->string('owner_phone')->nullable();
            $table->string('owner_postcode')->nullable();

            $table->string('dog_size')->nullable();   // small / medium / large / XL, free text for v1
            $table->string('dog_breed')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time_window')->nullable(); // e.g. "morning", "after 3pm" — free text, no calendar
            $table->text('notes')->nullable();

            $table->enum('status', ['new', 'contacted', 'completed', 'declined'])->default('new');
            $table->timestamp('review_requested_at')->nullable(); // set when status -> completed triggers the review-request email

            $table->timestamps();

            $table->index(['groomer_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
