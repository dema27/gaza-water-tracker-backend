<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // admin, field_coordinator, focal_person, ngo_user (SRS 2.2)
            $table->string('role', 30)->default('ngo_user')->after('password');
            $table->foreignId('organization_id')->nullable()->after('role')
                ->constrained()->nullOnDelete();
            // only used by focal persons: the one site they confirm for
            $table->foreignId('site_id')->nullable()->after('organization_id')
                ->constrained()->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('site_id'); // FR-A3
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('site_id');
            $table->dropConstrainedForeignId('organization_id');
            $table->dropColumn(['role', 'approved_at']);
        });
    }
};
