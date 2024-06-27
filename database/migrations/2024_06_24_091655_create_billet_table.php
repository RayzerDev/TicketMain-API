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
        Schema::create('billet', function (Blueprint $table) {
            $table->integer('quantite');
            $table->integer('prix_id');
            $table->integer('reservation_id');

            $table->foreign('prix_id')->references('id')->on('prix')->onDelete('cascade');
            $table->foreign('reservation_id')->references('id')->on('reservation');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billet');
    }
};
