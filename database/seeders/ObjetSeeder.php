<?php

namespace Database\Seeders;

use App\Models\Objet;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ObjetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        $labels = [
            "Besoin d'aide",
            "Poser une question",
            "Faire une suggestion",
            "Faire un commentaire",
            "Autres"
        ];
    
        foreach ($labels as $label) {
            Objet::create([
                'label' => $label,
                'token' => Str::random(10),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
