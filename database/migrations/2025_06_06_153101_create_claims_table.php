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
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('reward_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('status', ['rejected', 'sent', 'accepted', 'completed']); // 0 = Rejeté, 1 = Envoyé, 2 = Acepté, 3 = Terminé
            $table->string('token', 50)->unique(); // Token unique
            $table->text('answerBureau')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
