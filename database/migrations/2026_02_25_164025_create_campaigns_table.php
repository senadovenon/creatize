<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            // annonceur
            $table->foreignId('advertiser_id')->constrained('users')->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            // budget et dates (paramétrable)
            $table->unsignedBigInteger('budget')->default(0); // en plus petite unité (GNF, XOF, etc.)
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();

            $table->enum('status', ['draft', 'published', 'paused', 'closed'])->default('draft');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['advertiser_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};