<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roulette_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('winner_id')->constrained('residents')->cascadeOnDelete();
            $table->foreignId('spun_by')->constrained('residents')->cascadeOnDelete();
            $table->timestamp('spun_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roulette_history');
    }
};