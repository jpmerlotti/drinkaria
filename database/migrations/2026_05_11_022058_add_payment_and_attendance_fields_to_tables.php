<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('pix_key')->nullable()->after('total_cost');
            $table->string('pix_name')->nullable()->after('pix_key');
            $table->boolean('is_finished')->default(false)->after('is_active');
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->boolean('is_present')->default(false)->after('snack_suggestion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['pix_key', 'pix_name', 'is_finished']);
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn('is_present');
        });
    }
};
