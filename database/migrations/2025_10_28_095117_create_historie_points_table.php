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
        Schema::create('historie_points', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique(); // Numéro de demande unique
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            // Nombre de points convertis ou reçus
            $table->integer('points');
            // Montant reçu en FCFA après conversion
            $table->bigInteger('amount_fcfa')->nullable();
            // Taux de conversion (facultatif, utile si le taux peut varier)
            $table->bigInteger('conversion_rate')->nullable();
            $table->enum('type', ['conversion', 'reception']); // Type d'opération : conversion ou réception
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historie_points');
    }
};
