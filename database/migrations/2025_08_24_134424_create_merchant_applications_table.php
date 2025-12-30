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
        Schema::create('merchant_applications', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique(); // Numéro de demande unique
            // Informations personnelles
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->text('address');    
            
            // Informations commerciales
            $table->string('business_name');
            $table->text('business_description');
            $table->text('business_address')->nullable();
            $table->enum('years_experience', ['0-1', '1-3', '3-5', '5-10', '10+'])->nullable();
            
            // Commentaires administrateur
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Préférences
            $table->boolean('terms_accepted');

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->cascadeOnUpdate()->cascadeOnDelete(); // Quel admin a traité la demande
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete(); // Relation avec l'utilisateur (si connecté)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_applications');
    }
};
