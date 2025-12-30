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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom du fournisseur
            $table->string('email')->nullable(); // Email (optionnel)
            $table->string('phone'); // Téléphone
            $table->string('address'); // Adresse physique
            $table->text('notes')->nullable(); // Remarques
            $table->string('token', 50)->unique(); // Slug ou token unique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
