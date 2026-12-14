<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Add your business" submissions from groomers that are not on Google. Reviewed by an admin
 * before any listing is created, so this never writes to `groomers` directly.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('business_email');
            $table->string('phone');
            $table->string('postcode');
            $table->foreignId('county_id')->nullable()->constrained()->nullOnDelete();
            $table->string('county_other')->nullable(); // when the county is not one we cover yet
            $table->string('area'); // town or area as typed by the owner
            $table->string('website', 500)->nullable();
            $table->text('description')->nullable();
            $table->json('services')->nullable();
            $table->text('coverage');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('groomer_id')->nullable()->constrained()->nullOnDelete(); // set when approved
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_submissions');
    }
};
