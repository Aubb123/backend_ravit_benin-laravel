<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        // Récupérer le pays Bénin
        $benin = Country::where('name', 'Bénin')->first();
        
        if (!$benin) {
            $this->command->error('Le pays "Bénin" n\'existe pas dans la base de données. Veuillez d\'abord exécuter le CountrySeeder.');
            return;
        }

        // Les 12 départements du Bénin
        $departments = [
            'Alibori',
            'Atacora', 
            'Atlantique',
            'Borgou',
            'Collines',
            'Couffo',
            'Donga',
            'Littoral',
            'Mono',
            'Ouémé',
            'Plateau',
            'Zou',
        ];

        foreach ($departments as $departmentName) {
            Department::create([
                'countrie_id' => $benin->id,
                'name' => $departmentName,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // $this->command->info('Les départements du Bénin ont été créés avec succès !');
       
    }
}
