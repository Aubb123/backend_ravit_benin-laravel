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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('token', 50)->unique();
            $table->string('fullname')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('sexe', ['homme', 'femme'])->nullable();
            $table->string('path_img')->default('others/all/users/images/default.jpg');
            $table->boolean('etat')->default(true); // État du compte (bloqué/débloqué) True = Actif (Débloqué)  False = Désactivé (bloqué)
            // ...
            $table->string('phone')->nullable();
            $table->bigInteger('balance')->default(0); // Solde actuel
            $table->bigInteger('caution_balance')->default(0); // Montant de caution disponible
            $table->integer('reward_points')->default(0); // Solde de points de récompense
            $table->string('referral_code')->nullable(); // Si un utilisateur décide de devenir partenaire de la platforme sont code de référant est générer
            $table->foreignId('user_id')->nullable()->cascadeOnUpdate()->cascadeOnDelete(); // 	Id de l’affiliant nullable

            $table->string('fedapay_customer_id')->nullable(); // Identifiant du client FedaPay

            // ...
            $table->foreignId('role_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->rememberToken();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('token', 50)->unique();
            $table->string('otp_code')->unique();
            $table->boolean('use')->default(false); // FALSE = Inutilisé TRUE = Utilisé
            $table->dateTime('reset_token_expires_at');
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
