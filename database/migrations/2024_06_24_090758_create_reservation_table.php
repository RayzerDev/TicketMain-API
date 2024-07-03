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
        Schema::create('reservation', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_res');
            $table->integer('nb_billets');
            $table->integer('montant');
            $table->enum('statut', ['EN_ATTENTE', 'PAYE', 'ANNULE', 'BILLET_EDITE']);
            $table->integer('evenement_id');
            $table->integer('client_id');
            $table->string('qr_token')->nullable();
            $table->boolean('est_utilise')->default(false);
            $table->foreign('evenement_id')->references('id')->on('evenement');
            $table->foreign('client_id')->references('id')->on('client');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation');
    }
};
