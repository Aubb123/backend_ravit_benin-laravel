<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Setting::create([
            'key' => 'Logo',
            'value' => 'others/all/assets/images/logo.jpg',
            'description' => 'Chemin vers le fichier image utilisé comme logo principal de la plateforme. Ce logo sera affiché dans l’interface publique, l’espace utilisateur, d\'administration et de livraison. Il peut être modifié pour refléter l’identité visuelle de la marque.',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Setting::create([
            'key' => 'point_value_fcfa',
            'value' => 10,
            'description' => 'Détermine la valeur monétaire d’un point de fidélité dans le système d’affiliation. Par exemple, si un utilisateur cumule 100 points, cela équivaut à 1.000 FCFA (100 x 10). Ce paramètre permet de configurer les récompenses basées sur les performances ou les achats cumulés.',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        

    }
}
