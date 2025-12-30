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
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('pack_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('fullname');
            $table->string('email');

            $table->boolean('is_customized')->default(false);  // False → le client a commandé le pack tel qu’il est dans le catalogue || True → le client a modifié (personnalisé) le contenu du pack (ex. suppression ou ajout de certains produit)
            $table->text('order_contents'); // Contenu de la commande
            $table->string('phone');

            $table->bigInteger('amount_total'); // Le cout total de la commande.
            $table->bigInteger('amount_paid')->default(0); // Montant déjà payé
            $table->bigInteger('amount_refunded')->default(0); // Montant remboursé

            $table->enum('payment_status', ['pending', 'in_progress', 'paid', 'cancelled'])->default('pending'); // En attente, En cours, Payé, Anuller
            $table->enum('statut', ['failure', 'success'])->default('success');

            $table->date('due_date');  // Date limite de paiement
            $table->dateTime('paid_at')->nullable(); // Date de paiement complet (si applicable)
            $table->string('token', 50)->unique(); // Token unique
            
            $table->text('other_info')->nullable(); // Autres informations liée à la commande 
            $table->text('notes')->nullable(); // Notes liée à la commande 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
