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
        Schema::create('participant', function (Blueprint $table) {
            $table->integer('evenement_id');
            $table->integer('artiste_id');
            $table->integer('ordre')->default(1);

            $table->foreign('evenement_id')->references('id')->on('evenement');
            $table->foreign('artiste_id')->references('id')->on('artiste');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participant');
    }
};
