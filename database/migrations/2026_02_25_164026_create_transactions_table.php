<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // payeur (souvent advertiser)
            $table->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();

            $table->unsignedBigInteger('amount'); // plus petite unité
            $table->string('currency', 10)->default('GNF');

            $table->string('provider')->nullable();      // ex: OrangeMoney, MTN, Stripe...
            $table->string('reference')->nullable();     // ref opérateur
            $table->enum('status', ['pending', 'success', 'failed', 'cancelled'])->default('pending');

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};