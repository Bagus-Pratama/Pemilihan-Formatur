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
        Schema::create('vote_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vote_id')
                ->constrained('votes')
                ->cascadeOnDelete();

            $table->foreignId('formatur_id')
                ->constrained('formaturs')
                ->restrictOnDelete();

            $table->unique(['vote_id', 'formatur_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_details');
    }
};
