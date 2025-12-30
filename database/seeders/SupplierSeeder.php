<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Supplier::create([
            'name' => 'RaviT',
            'email' => 'ravit.benin@gmail.com',
            'phone' => '+2290164741409',
            'address' => 'BENIN',
            'notes' => 'XX',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Supplier::create([
        //     'name' => 'TropicFood Distribution',
        //     'email' => 'service@tropicfood.com',
        //     'phone' => '+22961325487',
        //     'address' => 'Porto-Novo, Bénin',
        //     'notes' => 'Fournisseur de packs alimentaires pour collectivités.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Bénin Fruits & Légumes',
        //     'email' => 'beninfruits@bfal.bj',
        //     'phone' => '+22994004567',
        //     'address' => 'Abomey-Calavi',
        //     'notes' => 'Spécialiste des fruits bio.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Global Pack Africa',
        //     'email' => null,
        //     'phone' => '+22992001234',
        //     'address' => 'Parakou',
        //     'notes' => 'Importateur de denrées non.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Méditerranéenne Agro',
        //     'email' => 'info@medagro.com',
        //     'phone' => '+22992001234',
        //     'address' => 'Cotonou',
        //     'notes' => 'Produits méditerranéens (huile, olives, semoules).',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'GRAINS Distribution',
        //     'email' => 'grains@distrib.bj',
        //     'phone' => '+22966778899',
        //     'address' => 'Bohicon',
        //     'notes' => null,
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Epicerie Verte SARL',
        //     'email' => 'epicerieverte@gmail.com',
        //     'phone' => '+22997979797',
        //     'address' => 'Cotonou, quartier Zogbo',
        //     'notes' => 'Produits végétariens et vegan.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Sahel Agro Bénin',
        //     'email' => null,
        //     'phone' => '+22998334422',
        //     'address' => 'Natitingou',
        //     'notes' => 'Spécialisé dans les céréales du Nord Bénin.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Super Céréales Bénin',
        //     'email' => 'contact@supercereales.bj',
        //     'phone' => '+22961710000',
        //     'address' => 'Cotonou',
        //     'notes' => null,
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'BIO YOVO SARL',
        //     'email' => 'contact@bioyovo.com',
        //     'phone' => '+22990543210',
        //     'address' => 'Allada',
        //     'notes' => 'Partenaire pour le pack famille bio.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Les Jardins de l’Atlantique',
        //     'email' => 'jardins.atlantique@outlook.com',
        //     'phone' => '+22993453412',
        //     'address' => 'Ouidah',
        //     'notes' => 'Fruits et légumes frais en circuit court.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'VitaPack Export',
        //     'email' => 'contact@vitapack-export.fr',
        //     'phone' => '+22962114589',
        //     'address' => 'Cotonou',
        //     'notes' => 'Fournisseur de packs européens.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Bénin Nutrition SARL',
        //     'email' => 'beninutrition@health.bj',
        //     'phone' => '+22960884411',
        //     'address' => 'Lokossa',
        //     'notes' => 'Produits nutritionnels spécialisés.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Savannah Agro',
        //     'email' => 'savannah.agro@bjmail.com',
        //     'phone' => '+22996231200',
        //     'address' => 'Malanville',
        //     'notes' => 'Fournisseur de haricots, mil, maïs.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Supplier::create([
        //     'name' => 'Fresh & Easy Market',
        //     'email' => 'support@freshneasy.com',
        //     'phone' => '+22962000011',
        //     'address' => 'Cotonou (Fidjrossè)',
        //     'notes' => 'Épicerie urbaine partenaire.',
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);
    }
}