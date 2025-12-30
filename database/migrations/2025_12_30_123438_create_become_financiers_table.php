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
        Schema::create('become_financiers', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique(); 

            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // Relation avec l'utilisateur (si connecté)

            // Informations personnelles
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->text('address');
            $table->decimal('proposed_amount', 15, 2);
            $table->text('request_reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('become_financiers');
    }
};
