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
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->decimal('earnings', 10, 2); 
            $table->boolean('statut')->default(false); // FALSE = Annuler TRUE = Succès
            $table->boolean('is_used')->default(false); // FALSE = Non utilisé TRUE = Utilisé
            $table->foreignId('parrain_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete(); // id utilisateur parrain
            $table->foreignId('order_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // id utilisateur qui a un parrain
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
