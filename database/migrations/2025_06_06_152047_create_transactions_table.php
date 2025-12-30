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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete(); 
            $table->foreignId('payment_method_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // Caution, Compte principal, MTN Mobile Money
            $table->foreignId('order_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // Plus de nullable méthode
            
            $table->string('transaction_id')->nullable();
            $table->string('transaction_status')->nullable();

            // TYPE DE TRANSACTION
            $table->enum('transaction_type', ['manuel', 'automatique'])->default('manuel'); // Type de transaction

            $table->bigInteger('amount');
            $table->string('transaction_number')->nullable();
            $table->boolean('etat')->default(true); // False == Échecs  TRUE === Success
            $table->string('token', 50)->unique(); // Token unique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
