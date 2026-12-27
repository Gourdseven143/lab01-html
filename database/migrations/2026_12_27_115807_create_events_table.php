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
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->string('title', 150);
            $table->text('description');
            $table->dateTime('starts_at');
            $table->string('venue', 150);
            $table->unsignedInteger('capacity');
            $table->string('status', 30)->default('upcoming');

            $table->timestamps();

            $table->index('starts_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};