<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('water_point_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20);
            $table->unsignedSmallInteger('queue_minutes')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('verified')->default(false);
            $table->timestamp('reported_at'); // when it happened (R needs this for the 14 days)
            $table->timestamps();

            $table->index(['water_point_id', 'reported_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_reports');
    }
};

