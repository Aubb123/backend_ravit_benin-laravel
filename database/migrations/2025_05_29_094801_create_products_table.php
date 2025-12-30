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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->bigInteger('sale_price'); // prix vente
            $table->bigInteger('purchase_price'); // prix achat
            $table->text('description');
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('categorie_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->boolean('is_perishable')->default(false); // true → le produit est un produit frais (ex. : viande, lait…)    &&   false → non frais (riz, conserves, etc.)
            $table->string('token', 50)->unique(); // Slug ou token unique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
