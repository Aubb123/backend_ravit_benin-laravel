<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\District;
use App\Models\Municipality;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        // Districts organisés par commune avec prix de livraison réalistes
        $districtsByMunicipality = [
            'Abomey-Calavi' => [
                // Centre ville 1 - Zone Godomey et périphéries (800-1000 FCFA)
                ['name' => 'Godomey', 'delivery_amount' => 900],
                ['name' => 'Godomey Togoudo', 'delivery_amount' => 900],
                ['name' => 'Godomey Fignonhou', 'delivery_amount' => 900],
                ['name' => 'Godomey Assrossa', 'delivery_amount' => 900],
                ['name' => 'Godomey Houédonou', 'delivery_amount' => 900],
                ['name' => 'Cococodji', 'delivery_amount' => 900],
                ['name' => 'Tankpè', 'delivery_amount' => 900],
                ['name' => 'Djadjo', 'delivery_amount' => 900],
                ['name' => 'Séminaire', 'delivery_amount' => 900],
                ['name' => 'Aitchedji', 'delivery_amount' => 900],
                ['name' => 'Zogbadje', 'delivery_amount' => 900],
                ['name' => 'Maria Gleta', 'delivery_amount' => 900],
                ['name' => 'Womey Awake', 'delivery_amount' => 900],
                ['name' => 'Itta', 'delivery_amount' => 900],
                ['name' => 'Tokan', 'delivery_amount' => 900],
                ['name' => 'Houéto', 'delivery_amount' => 900],
                
                // Centre ville 2 - Zone Cocotomey, Aglouza (1000-1200 FCFA)
                ['name' => 'Cocotomey', 'delivery_amount' => 1100],
                ['name' => 'Aglouza-Carrefour', 'delivery_amount' => 1100],
                ['name' => 'Dekougbe', 'delivery_amount' => 1100],
                ['name' => 'Sedegbe', 'delivery_amount' => 1100],
                
                // Centre ville 3 - Zone Hôpital/Mairie/Satellite (1000-1200 FCFA)
                ['name' => 'Abomey-Calavi Centre', 'delivery_amount' => 1100],
                ['name' => 'Hôpital de Zone', 'delivery_amount' => 1100],
                ['name' => 'Mairie', 'delivery_amount' => 1100],
                ['name' => 'Satellite', 'delivery_amount' => 1100],
                ['name' => 'Aconville', 'delivery_amount' => 1100],
                
                // Centre ville 4 - Zone Zoundja (1200-1500 FCFA)
                ['name' => 'Zoundja', 'delivery_amount' => 1350],
                ['name' => 'Pavé Kerekou', 'delivery_amount' => 1350],
                ['name' => 'Missessinto', 'delivery_amount' => 1350],
                ['name' => 'Témoin Jéhovah', 'delivery_amount' => 1350],
                
                // Périphéries lointaines (négociable, prix moyen élevé)
                ['name' => 'Akassato', 'delivery_amount' => 1800],
                ['name' => 'Hêvié', 'delivery_amount' => 1800],
                ['name' => 'Ouèdo', 'delivery_amount' => 1800],
                ['name' => 'Zinvié', 'delivery_amount' => 1800],
                ['name' => 'Glo-Djigbé', 'delivery_amount' => 2000],
                ['name' => 'Abattoir', 'delivery_amount' => 1800],
                ['name' => 'Sekandji', 'delivery_amount' => 1800],
                ['name' => 'PK10', 'delivery_amount' => 1800],
                ['name' => 'Kpahou', 'delivery_amount' => 1800],
                ['name' => 'Adjagbo', 'delivery_amount' => 1800],
                ['name' => 'Zoca', 'delivery_amount' => 1100],
                ['name' => 'Kpota', 'delivery_amount' => 1100],
            ],
            
            'Cotonou' => [
                // Centre ville 1 - Zone Tokpa/Menontin (1000-1200 FCFA)
                ['name' => 'Dantokpa', 'delivery_amount' => 1100],
                ['name' => 'Ménontin', 'delivery_amount' => 1100],
                ['name' => 'Agla', 'delivery_amount' => 1100],
                ['name' => 'Agla Hlazounto', 'delivery_amount' => 1100],
                ['name' => 'Agontinkon', 'delivery_amount' => 1100],
                ['name' => 'Étoile', 'delivery_amount' => 1100],
                ['name' => 'Marina', 'delivery_amount' => 1100],
                ['name' => 'Zongo', 'delivery_amount' => 1100],
                ['name' => 'Vedoko', 'delivery_amount' => 1100],
                ['name' => 'Vodjè', 'delivery_amount' => 1100],
                ['name' => 'Houéyiho', 'delivery_amount' => 1100],
                ['name' => 'Gbégamey', 'delivery_amount' => 1100],
                ['name' => 'Gbedjromede', 'delivery_amount' => 1100],
                ['name' => 'Saint-Michel', 'delivery_amount' => 1100],
                ['name' => 'Zogbo', 'delivery_amount' => 1100],
                ['name' => 'Jéricho', 'delivery_amount' => 1100],
                ['name' => 'Fifadji', 'delivery_amount' => 1100],
                ['name' => 'Mahoule', 'delivery_amount' => 1100],
                ['name' => 'Aidjedo', 'delivery_amount' => 1100],
                ['name' => 'Missèbo', 'delivery_amount' => 1100],
                ['name' => 'Sainte-Rita', 'delivery_amount' => 1100],
                ['name' => 'Sco-Agbeto', 'delivery_amount' => 1100],
                ['name' => 'Kouhounou', 'delivery_amount' => 1100],
                ['name' => 'Kindonou', 'delivery_amount' => 1100],
                ['name' => 'Tokplégbé', 'delivery_amount' => 1100],
                ['name' => 'Ayélawadjè', 'delivery_amount' => 1100],
                ['name' => 'Vossa', 'delivery_amount' => 1100],
                
                // Centre ville 2 - Zone Fidjrossè/Cadjèhoun (1200-1500 FCFA)
                ['name' => 'Fidjrossè', 'delivery_amount' => 1350],
                ['name' => 'Fidjrossè Plage', 'delivery_amount' => 1350],
                ['name' => 'Adjaha', 'delivery_amount' => 1350],
                ['name' => 'Akogbato', 'delivery_amount' => 1350],
                ['name' => 'Cadjèhoun', 'delivery_amount' => 1350],
                ['name' => 'Haie Vive', 'delivery_amount' => 1350],
                ['name' => 'Hlakodji', 'delivery_amount' => 1350],
                ['name' => 'Ganhi', 'delivery_amount' => 1350],
                ['name' => 'Djidje', 'delivery_amount' => 1350],
                ['name' => 'Camp Guezo', 'delivery_amount' => 1350],
                ['name' => 'CNHU', 'delivery_amount' => 1350],
                
                // Centre ville 3 - Zone Akpakpa (1500-2000 FCFA)
                ['name' => 'Akpakpa', 'delivery_amount' => 1750],
                ['name' => 'Akpakpa Dodomè', 'delivery_amount' => 1750],
                ['name' => 'Akpakpa Avotrou', 'delivery_amount' => 1750],
                ['name' => 'Akpakpa Missèbo', 'delivery_amount' => 1750],
                ['name' => 'Midombo', 'delivery_amount' => 1750],
                ['name' => 'Dedokpo', 'delivery_amount' => 1750],
                ['name' => 'Suru Lere', 'delivery_amount' => 1750],
                ['name' => 'Avotrou', 'delivery_amount' => 1750],
                ['name' => 'Tanto', 'delivery_amount' => 1750],
                ['name' => 'Sodjatimin', 'delivery_amount' => 1750],
                ['name' => 'Béninoise', 'delivery_amount' => 1750],
                ['name' => 'Ministère de la Santé', 'delivery_amount' => 1750],
            ],
            
            'Ouidah' => [
                ['name' => 'Ouidah Centre', 'delivery_amount' => 2500],
                ['name' => 'Pahou', 'delivery_amount' => 2500],
            ],
            
            'Sèmè-Podji' => [
                ['name' => 'Sèmè-Podji Centre', 'delivery_amount' => 2000],
                ['name' => 'Ekpè', 'delivery_amount' => 2000],
            ],
            
            'Zè' => [
                ['name' => 'Zè Centre', 'delivery_amount' => 2500],
            ],
            
            'Toffo' => [
                ['name' => 'Toffo-Djègbè', 'delivery_amount' => 2500],
            ],
            
            'Allada' => [
                ['name' => 'Agblangandan', 'delivery_amount' => 2500],
            ],
            
            // Périphérie élargie (Environs)
            'Sô-Ava' => [
                ['name' => 'Togbin', 'delivery_amount' => 3000],
                ['name' => 'Togbin Plage', 'delivery_amount' => 3000],
                ['name' => 'Avlékété', 'delivery_amount' => 3000],
                ['name' => 'Djègbadji', 'delivery_amount' => 3000],
            ],
        ];

        $totalDistricts = 0;
        $createdDistricts = 0;

        foreach ($districtsByMunicipality as $municipalityName => $districts) {
            // Récupérer la commune
            $municipality = Municipality::where('name', $municipalityName)->first();
            
            if (!$municipality) {

                $this->command->warn("La commune '{$municipalityName}' n'existe pas dans la base de données.");
                continue;

            }

            foreach ($districts as $district) {
                // Vérifier si le district existe déjà
                $existingDistrict = District::where('municipalitie_id', $municipality->id)
                    ->where('name', $district['name'])
                    ->first();

                if (!$existingDistrict) {
                    District::create([
                        // 'municipalitie_id' => $municipality->id ?? null,
                        'municipalitie_id' => null,
                        'name' => $district['name'],
                        'delivery_amount' => $district['delivery_amount'],
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $createdDistricts++;
                }
            }

            $totalDistricts += count($districts);
        }

        $this->command->info("Terminé ! {$createdDistricts}/{$totalDistricts} districts créés avec succès.");
    }
}