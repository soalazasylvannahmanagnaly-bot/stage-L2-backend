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
        Schema::create('entretiens', function (Blueprint $table) {
            $table->id('id_entretien');
            $table->date('date_entretien');
            $table->text('description');
            $table->decimal('cout', 10, 2); // exemple : 99999999.99
            $table->string('garage');

            // clé étrangère vers vehicules
            $table->unsignedBigInteger('vehicule_id');
            $table->foreign('vehicule_id')
                ->references('id_vehicule')
                ->on('vehicules')
                ->onDelete('cascade');

            $table->timestamps(); // ajoute created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entretiens');
    }
};
