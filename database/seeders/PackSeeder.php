<?php

namespace Database\Seeders;

use App\Models\Pack;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Pack::create([
            'name' => 'Pack étudiant',
            'description' => 'Conçu pour les étudiants',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        Pack::create([
            'name' => 'Pack ma famille',
            'description' => '<p>Ce pack est conçu pour les familles soucieuses de leur santé ou suivant un régime alimentaire plus léger. Il privilégie des aliments faibles en gras, en sucre et en sel, tout en conservant l’essentiel : l’équilibre, la variété et le goût. On y retrouve des légumes frais, des protéines, des céréales complètes et des encas sains. Parfait pour les étudiants actifs ou en période d’examens, ce pack soutient la concentration, la forme physique et le bien-être général sans alourdir ni fatiguer l’organisme.<span style="color: rgb(27, 27, 27); font-family: Poppins, sans-serif; font-size: 14px;">&nbsp; &nbsp; &nbsp;&nbsp;</span></p>',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack célibataire',
            'description' => 'Le pack idéal pour les personnes vivant seules et recherchant une solution alimentaire pratique, complète et savoureuse. Il propose un assortiment équilibré de produits végétaux et animaux, permettant de varier les menus tout en évitant le gaspillage. Facile à stocker et à préparer, ce pack offre suffisamment de diversité pour couvrir les besoins d’un adulte actif tout au long de la semaine, avec des portions adaptées à une personne. Il allie nutrition, praticité et plaisir de manger, même en solo, sans compromis sur la qualité ni sur la diversité.',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack petit-déjeuner',
            'description' => '<p>Le Pack Petit-déjeuner regroupe les produits essentiels pour démarrer la journée avec énergie et équilibre. Il est conçu pour convenir aussi bien aux étudiants, jeunes actifs qu’aux familles, en combinant boissons chaudes, accompagnements sucrés et options rapides à consommer.</p>',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack personnalisable',
            'description' => 'Conçu pour être personnalisé à ton image',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack grande famille',
            'description' => 'Ce pack est conçu pour les familles de plus de trois membres&nbsp;',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack maman & bébé',
            'description' => 'Le <b>Pack Nutrition Maman &amp; Bébé RaviT</b> est une solution complète et bienveillante, conçue pour soutenir les mamans et assurer une nutrition optimale et des soins essentiels à leur bébé. Nous avons sélectionné avec soin des produits de haute qualité qui répondent aux besoins spécifiques de cette période cruciale, en simplifiant votre quotidien.',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack kit maternité',
            'description' => '<p data-path-to-node="4">Le <b>Kit Maternité RaviT</b> est conçu pour être un compagnon indispensable pour les futures mamans, simplifiant les préparatifs avant l\'arrivée du bébé à l\'hôpital ou à la maison. Ce kit regroupe tous les articles de première nécessité, souvent exigés par les maternités, pour garantir le confort et l\'hygiène de la mère et du nouveau-né dès les premières heures.</p><p data-path-to-node="5"></p><h4><b>Ce que ce pack apporte :</b></h4><p></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Pour Maman :</b> Articles d\'hygiène et de confort essentiels pour la période de post-partum (serviettes hygiéniques, produits de toilette, etc.).</p></li><li><p data-path-to-node="6,1,0"><b>Pour Bébé :</b> Premiers vêtements, articles d\'hygiène et de soin indispensables pour accueillir le nouveau-né (couches, savon doux, couverture, etc.).</p></li></ul><p data-path-to-node="7"></p><h4><b>Avantages Clés du Pack :</b></h4><p></p><ul data-path-to-node="8"><li><p data-path-to-node="8,0,0"><b>Praticité Extrême :</b> Un kit tout-en-un qui élimine le stress de l\'oubli de produits essentiels.</p></li><li><p data-path-to-node="8,1,0"><b>Sécurité &amp; Hygiène :</b> Articles de qualité pour assurer le meilleur départ possible au bébé et le confort de la mère.</p></li><li><p data-path-to-node="8,2,0"><b>Économie de Temps :</b> Le pack est prêt à l\'emploi et peut être facilement transporté à la maternité.</p></li><li><p data-path-to-node="8,3,0"><b>Accès Facilité :</b> Obtenez ce kit vital à crédit via l\'application RaviT, assurant la sérénité financière avant et après l\'accouchement.</p></li></ul>',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack jeune couple',
            'description' => 'Description du pack',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        Pack::create([
            'name' => 'Pack vegan',
            'description' => 'Description du pack',
            'user_id' => 1,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);



















        // Pack::create([
        //     'name' => 'Pack étudiant',
        //     'description' => 'Conçu",
        //     'user_id' => 1,
        //     'etat' => true,
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

    }
}
