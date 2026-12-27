<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);                       // truck, well, tank, desal
            $table->string('status', 20)->default('working'); // working, reduced, broken, out_of_fuel
            $table->unsignedTinyInteger('trucks_per_day')->default(0);
            $table->unsignedInteger('liters_per_delivery')->default(10000); // placeholder 10 m3
            $table->timestamp('status_updated_at')->nullable(); // lastUpdateHours is computed from this
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_points');
    }
};
