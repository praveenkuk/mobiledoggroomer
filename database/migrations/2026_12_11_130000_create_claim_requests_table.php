<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Claim or add your business" submissions (PRD §7.3). A request is reviewed by
 * an admin before any groomer record is changed, so it is its own table and
 * never writes to `groomers` directly.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claim_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('groomer_id')->nullable()->constrained()->nullOnDelete(); // set when claiming an existing listing
            $table->string('business_name');
            $table->string('business_email');
            $table->string('phone');
            $table->string('postcode');
            $table->text('coverage'); // public areas covered, free text
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_requests');
    }
};
