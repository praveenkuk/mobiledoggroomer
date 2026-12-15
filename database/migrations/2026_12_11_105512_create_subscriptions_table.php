<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Featured / Video Premium billing (PRD §7.4, Stripe Billing + Checkout
     * per §10). This is a Wave 0 schema placeholder, not wired to Stripe yet
     * — if Laravel Cashier is adopted at Wave 2, its own migration may
     * supersede/extend this table; flag that decision in HANDOFF_NOTES.md
     * when Wave 2 starts rather than assuming now.
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('groomer_id')->constrained()->cascadeOnDelete();
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable()->unique();
            $table->enum('tier', ['featured', 'video_premium']);
            $table->enum('status', ['trialing', 'active', 'past_due', 'canceled', 'incomplete'])->default('incomplete');
            $table->timestamp('current_period_end')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamps();

            $table->index(['groomer_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
