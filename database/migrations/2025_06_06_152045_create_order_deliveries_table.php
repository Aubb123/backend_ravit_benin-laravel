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
        Schema::create('order_deliveries', function (Blueprint $table) {
            $table->id();
            $table->enum('numero', [1, 2]); // Première livraison du mois ou Deuxieme livraison du mois
            $table->foreignId('order_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('order_status', ['pending', 'processing_in_progress', 'processing_completed', 'delivery_in_progress', 'delivered', 'cancel'])->default('pending'); // En attente, Traitement en cours, Traitement terminé, Livraison en cours, Livré, Annuler

            $table->string('transaction_id')->nullable();
            $table->string('transaction_status')->nullable();
    
            $table->date('first_delivery_date');
            $table->date('second_delivery_date'); 
            $table->date('third_delivery_date'); 
            $table->date('fourth_delivery_date'); 
            $table->date('delivery_date')->nullable(); 
            $table->enum('delivery_type', ['home', 'pickup'])->default('home'); // Home == Livraison à domicile && pickup == Retrait par le client dans les locaux
            $table->string('delivery_address');  // Adresse de livraison
            $table->bigInteger('delivery_amount')->default(0); // Prix de la livraison

            $table->text('other_info')->nullable(); // Autres informations liée à la livraison
            
            $table->string('code', 50)->unique(); // Code unique
	        $table->string('token', 50)->unique(); // Token unique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_deliveries');
    }
};
