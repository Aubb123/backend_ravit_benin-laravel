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
        Schema::create('merchant_products', function (Blueprint $table) {
            $table->id();
            // Relation avec la demande de marchand
            $table->foreignId('merchant_application_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            // Informations du produit
            $table->string('name');
            $table->text('description');
            $table->string('path_img');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_products');
    }
};
