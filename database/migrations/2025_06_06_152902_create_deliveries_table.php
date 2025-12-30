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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('order_deliverie_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('status', ['pending', 'in_progress', 'delivered', 'failed'])->default('pending'); // « En attente », « En cours », « Livré », « Échoué ou Échecs »
            $table->string('token', 50)->unique(); // Token unique
            $table->date('started_at')->nullable(); // Moment où le livreur a commencé la livraison. Départ des locaux de Ravit
            $table->date('delivered_at')->nullable(); // Date à laquel la livraison à été faites
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
