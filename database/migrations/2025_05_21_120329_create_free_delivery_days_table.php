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
        Schema::create('free_delivery_days', function (Blueprint $table) {
            $table->id();
            $table->string('label')->default('Livraison gratuite'); // Optionnel : "Livraison gratuite"
            $table->enum('month', ['28', '29', '30', '31'])->nullable(); // Si le moi se termine un 28, ou 29, ou 30 ou encore 31
            $table->integer('first_date'); // ex: Tout les 14, ou 16 du mois ou tout les 26 ou 28 du mois etc...
            $table->integer('second_date'); // ex: Tout les 14, ou 16 du mois ou tout les 26 ou 28 du mois etc...
            $table->integer('three_date'); // ex: Tout les 14, ou 16 du mois ou tout les 26 ou 28 du mois etc...
            $table->integer('for_date'); // ex: Tout les 14, ou 16 du mois ou tout les 26 ou 28 du mois etc...
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('free_delivery_days');
    }
};
