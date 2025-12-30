<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Municipality;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        // Communes du Bénin organisées par département
        $municipalitiesByDepartment = [
            'Alibori' => [
                'Banikoara',
                'Gogounou',
                'Kandi',
                'Karimama',
                'Malanville',
                'Ségbana',
            ],
            'Atacora' => [
                'Boukoumbé',
                'Cobly',
                'Kérou',
                'Kouandé',
                'Matéri',
                'Natitingou',
                'Pehunco',
                'Tanguiéta',
                'Toucountouna',
            ],
            'Atlantique' => [
                'Abomey-Calavi',
                'Allada',
                'Kpomassè',
                'Ouidah',
                'Sô-Ava',
                'Toffo',
                'Tori-Bossito',
                'Zè',
            ],
            'Borgou' => [
                'Bembéréké',
                'Kalalé',
                'N\'Dali',
                'Nikki',
                'Parakou',
                'Pèrèrè',
                'Sinendé',
                'Tchaourou',
            ],
            'Collines' => [
                'Bantè',
                'Dassa-Zoumè',
                'Glazoué',
                'Ouèssè',
                'Savalou',
                'Savé',
            ],
            'Couffo' => [
                'Aplahoué',
                'Djakotomey',
                'Dogbo',
                'Klouékanmè',
                'Lalo',
                'Toviklin',
            ],
            'Donga' => [
                'Bassila',
                'Copargo',
                'Djougou',
                'Ouaké',
            ],
            'Littoral' => [
                'Cotonou',
            ],
            'Mono' => [
                'Athiémé',
                'Bopa',
                'Comè',
                'Grand-Popo',
                'Houéyogbé',
                'Lokossa',
            ],
            'Ouémé' => [
                'Adjarra',
                'Adjohoun',
                'Aguégués',
                'Akpro-Missérété',
                'Avrankou',
                'Bonou',
                'Dangbo',
                'Porto-Novo',
                'Sèmè-Kpodji',
            ],
            'Plateau' => [
                'Adja-Ouèrè',
                'Ifangni',
                'Kétou',
                'Pobè',
                'Sakété',
            ],
            'Zou' => [
                'Abomey',
                'Agbangnizoun',
                'Bohicon',
                'Cové',
                'Djidja',
                'Ouinhi',
                'Za-Kpota',
                'Zangnanado',
                'Zogbodomey',
            ],
        ];

        $totalMunicipalities = 0;
        $createdMunicipalities = 0;

        foreach ($municipalitiesByDepartment as $departmentName => $municipalities) {
            // Récupérer le département
            $department = Department::where('name', $departmentName)->first();
            
            if (!$department) {
                $this->command->warn("Le département '{$departmentName}' n'existe pas dans la base de données.");
                continue;
            }

            // $this->command->info("Création des communes pour le département : {$departmentName}");

            foreach ($municipalities as $municipalityName) {
                Municipality::create([
                    'department_id' => $department->id,
                    'name' => $municipalityName,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $createdMunicipalities++;
            }

            $totalMunicipalities += count($municipalities);
        }

        // $this->command->info("Terminé ! {$createdMunicipalities}/{$totalMunicipalities} communes créées avec succès.");

    }
}
