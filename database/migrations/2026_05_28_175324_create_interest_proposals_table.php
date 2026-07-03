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
        Schema::create('interest_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->json('voted_dates')->nullable();
            $table->boolean('offers_hosting')->default(false);
            $table->text('hosting_address')->nullable();
            $table->integer('hosting_capacity')->nullable();
            $table->boolean('is_event_request')->default(false);
            $table->date('requested_event_date')->nullable();
            $table->text('requested_event_details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interest_proposals');
    }
};
