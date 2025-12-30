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
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // (moto, téléphone, etc..)
            $table->bigInteger('condition'); // Atteindre 500.000 FCFA de commande pour gagner un téléphone etc...
            $table->text('description');
            $table->string('path_img');
            $table->boolean('etat')->default(false); // FALSE = Récompense Inactif et non recevable TRUE = Récompense toujours actif et recevable
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('token', 50)->unique(); // Token unique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
