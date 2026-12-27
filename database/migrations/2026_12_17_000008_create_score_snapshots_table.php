<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('score_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->json('inputs');   // G, D, R, C values used
            $table->json('weights');  // weights used, so the score can be justified later
            $table->unsignedTinyInteger('score'); // 0..100
            $table->timestamp('calculated_at');

            $table->index(['site_id', 'calculated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_snapshots');
    }
};
