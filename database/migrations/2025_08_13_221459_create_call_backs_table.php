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
        Schema::create('call_backs', function (Blueprint $table) {
            $table->id();
            $table->string('financialTransactionId')->nullable();
            $table->string('externalId');
            $table->string('amount');
            $table->string('currency');
            $table->json('payer');
            $table->string('payerMessage');
            $table->string('payeeNote');
            $table->string('status');
            $table->string('reason')->nullable();
            $table->enum('type', ['caution', 'orders', 'delivery']);
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('call_backs');
    }
};
