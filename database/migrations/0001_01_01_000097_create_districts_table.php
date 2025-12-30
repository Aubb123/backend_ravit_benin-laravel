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
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipalitie_id')->nullable()->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            
            $table->string('name'); // Calavi Akassato Godomey Hêvié Kpanroun Togba Zinvié etc...
            $table->bigInteger('delivery_amount'); // Prix de livraison
            $table->boolean('is_active')->default(true); // Statut du district (actif ou inactif)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};
