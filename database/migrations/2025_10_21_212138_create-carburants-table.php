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
        Schema::create('carburants', function (Blueprint $table) {
            $table->id('id_carburant'); // clé primaire
            $table->string('station');
            $table->string('emplacement');
            $table->enum('produit', ['essence', 'gasoil'])->default('essence'); // type de carburant
            $table->decimal('quantite', 8, 2); // quantité en litres
            $table->decimal('prix_total', 10, 2); // prix total
            $table->date('date_achat'); // date d'achat
            $table->string('scan_recu')->nullable(); // fichier reçu optionnel
            

            // clé étrangère vers véhicules
            $table->unsignedBigInteger('vehicule_id');
            $table->foreign('vehicule_id')
                  ->references('id_vehicule')
                  ->on('vehicules')
                  ->onDelete('cascade');

            $table->timestamps(); // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carburants');
    }
};
