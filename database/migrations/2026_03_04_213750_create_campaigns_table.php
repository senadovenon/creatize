<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            // advertiser (user)
            $table->foreignId('advertiser_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');

            $table->string('platform')->nullable(); // instagram, tiktok, youtube...
            $table->string('country')->nullable();

            $table->unsignedInteger('budget')->nullable(); // en monnaie locale ou FCFA
            $table->unsignedInteger('min_followers')->nullable();

            $table->date('deadline')->nullable();

            $table->enum('status', ['draft', 'published', 'closed'])
                ->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};