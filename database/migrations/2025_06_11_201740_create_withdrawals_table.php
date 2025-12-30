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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('amount');
            $table->enum('from', ['pay', 'caution']); // PAY == Retrait depuis sont Compte principale && CAUTION == Retrait depuis sa caution
            $table->string('number_phone');
            $table->foreignId('payment_method_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('status', ['send', 'accept', 'rejected', 'processing_completed']); // Envoyer || Accepter || Rejeter || Traitement terminé
            $table->longText('answer_admins')->nullable();
	        $table->string('token', 50)->unique(); // Token unique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
