<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();          // the API sends this as "id"
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('area_en');                 // approximate label only
            $table->string('area_ar');
            $table->unsignedInteger('households');
            $table->decimal('avg_household_size', 4, 1)->default(5);
            $table->unsignedSmallInteger('target_lpd')->default(15);
            $table->unsignedInteger('distance_to_working_point_m')->nullable(); // fake number for now
            $table->boolean('is_sample')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};
