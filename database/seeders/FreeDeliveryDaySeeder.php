<?php

namespace Database\Seeders;

use App\Models\FreeDeliveryDay;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FreeDeliveryDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        // Mois à 31 jours
        FreeDeliveryDay::create([
            'month' => '31',
            'first_date' => 28,
            'second_date' => 29,
            'three_date' => 30,
            'for_date' => 31,
            'label' => 'Livraison gratuite - Mois à 31j',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Mois à 30 jours
        FreeDeliveryDay::create([
            'month' => '30',
            'first_date' => 27,
            'second_date' => 28,
            'three_date' => 29,
            'for_date' => 30,
            'label' => 'Livraison gratuite - Mois à 30j',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Février bissextile (29 jours)
        FreeDeliveryDay::create([
            'month' => '29',
            'first_date' => 26,
            'second_date' => 27,
            'three_date' => 28,
            'for_date' => 29,
            'label' => 'Livraison gratuite - Février (29j)',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Février non bissextile (28 jours)
        FreeDeliveryDay::create([
            'month' => '28',
            'first_date' => 25,
            'second_date' => 26,
            'three_date' => 27,
            'for_date' => 28,
            'label' => 'Livraison gratuite - Février (28j)',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
