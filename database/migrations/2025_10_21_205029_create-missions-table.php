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
        Schema::create('missions', function (Blueprint $table) {
            $table->id('id_mission');
            $table->text('objet');
            $table->string('client');
            $table->string('lieu_depart');
            $table->string('lieu_arrivee');
            $table->date('date_depart');
            $table->date('date_retour');
            $table->integer('kilometrage');
            $table->text('remarque')->nullable();

            // Clé étrangère vers vehicules
            $table->unsignedBigInteger('vehicule_id');
            $table->foreign('vehicule_id')
                ->references('id_vehicule')
                ->on('vehicules')
                ->onDelete('cascade');

            // Clé étrangère vers chauffeurs
            $table->unsignedBigInteger('chauffeur_id');
            $table->foreign('chauffeur_id')
                ->references('id_chauffeur')
                ->on('chauffeurs')
                ->onDelete('cascade');

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
