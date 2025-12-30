<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Blog::create([
            'title' => 'Manger sainement avec un petit budget',
            'token' => Str::random(10),
            'content' => "Beaucoup pensent que bien manger est réservé à ceux qui ont un portefeuille bien rempli. Pourtant, il est tout à fait possible de maintenir une alimentation équilibrée tout en respectant un budget modeste. Dans cet article, nous vous guidons à travers des astuces simples et efficaces pour optimiser vos courses : apprendre à planifier ses repas, acheter en vrac, privilégier les produits de saison ou encore cuisiner en grande quantité pour limiter le gaspillage. Nous aborderons également les erreurs courantes à éviter, comme céder aux plats préparés coûteux et pauvres en nutriments. Que vous soyez étudiant, parent ou simplement soucieux de vos dépenses, ces conseils vous permettront de faire des choix alimentaires plus sains, sans compromettre votre portefeuille.",
            'path_img' => 'others/all/blogs/images/default.jpg',
            'views' => 0,
            'time_read' => 7,
            'etat' => true,
            'categorie_id' => 1,
            'user_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Blog::create([
            'title' => 'Les 5 aliments à toujours avoir chez soi',
            'token' => Str::random(10),
            'content' => "Avoir certains produits de base dans sa cuisine peut littéralement sauver la mise lors des fins de mois difficiles ou quand on n’a pas le temps de faire les courses. Ces indispensables vous permettent de composer rapidement des repas complets, nourrissants et savoureux. Dans cet article, nous vous présentons les 5 aliments incontournables à toujours garder dans votre placard ou votre congélateur : des pâtes complètes aux légumes en conserve, en passant par les œufs, les légumineuses et les épices de base. Pour chacun, nous vous expliquons comment les utiliser, les conserver et les combiner pour maximiser leur potentiel. En bonus, nous partageons quelques recettes simples et économiques à base de ces aliments, idéales pour toute la famille.",
            'path_img' => 'others/all/blogs/images/default.jpg',
            'views' => 0,
            'time_read' => 6,
            'etat' => true,
            'categorie_id' => 2,
            'user_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Blog::create([
            'title' => 'Le rôle des légumineuses dans une alimentation équilibrée',
            'token' => Str::random(10),
            'content' => "Haricots rouges, lentilles, pois chiches, fèves… Les légumineuses sont souvent sous-estimées, pourtant elles regorgent de bienfaits pour la santé. Riches en protéines végétales, fibres, fer et minéraux essentiels, elles sont une excellente alternative à la viande, surtout lorsqu'on souhaite réduire son budget ou adopter une alimentation plus durable. Dans cet article, découvrez pourquoi les légumineuses méritent une place centrale dans vos repas. Nous vous expliquons comment les cuire, les conserver, et les marier avec d'autres aliments pour créer des plats équilibrés. En prime, nous partageons des idées de recettes traditionnelles et modernes, adaptées à tous les goûts. Intégrer ces super-aliments à votre quotidien, c’est faire un choix intelligent pour votre santé et pour votre portefeuille.",
            'path_img' => 'others/all/blogs/images/default.jpg',
            'views' => 0,
            'time_read' => 8,
            'etat' => true,
            'categorie_id' => 2,
            'user_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Blog::create([
            'title' => 'Pourquoi privilégier les packs récurrents ?',
            'token' => Str::random(10),
            'content' => "La gestion du quotidien peut vite devenir un casse-tête, surtout quand il s'agit des courses alimentaires. Entre le manque de temps et les dépenses imprévues, il est souvent difficile de maintenir une organisation stable. C’est là que les packs récurrents prennent tout leur sens. Grâce à ce système, vous recevez régulièrement les produits essentiels à votre foyer, sans avoir à y penser. Dans cet article, nous vous expliquons comment les packs récurrents vous aident à mieux gérer votre budget, à gagner du temps, et à éviter les oublis. Nous vous présentons aussi les différents types de packs disponibles sur RaviT, leur flexibilité, et comment les personnaliser selon vos besoins. Un choix pratique et économique, pour une vie plus simple et plus sereine.",
            'path_img' => 'others/all/blogs/images/default.jpg',
            'views' => 0,
            'time_read' => 5,
            'etat' => true,
            'categorie_id' => 1,
            'user_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Blog::create([
            'title' => 'Comment fonctionne le crédit alimentaire sur RaviT ?',
            'token' => Str::random(10),
            'content' => "Le crédit alimentaire est une solution innovante proposée par RaviT pour permettre à chacun de subvenir à ses besoins, même en période difficile. Grâce à ce système, vous pouvez commander vos produits alimentaires en avance et payer plus tard, selon des modalités simples, transparentes et accessibles. Dans cet article, nous vous expliquons en détail comment fonctionne le crédit alimentaire sur notre plateforme : du principe de caution à la validation de la commande, en passant par les conditions de remboursement. Vous découvrirez aussi les avantages de cette option : éviter les ruptures de stock à la maison, lisser vos dépenses sur le mois, et garder le contrôle sur vos finances. Enfin, nous répondrons à toutes vos questions fréquentes pour vous aider à utiliser ce service en toute confiance.",
            'path_img' => 'others/all/blogs/images/default.jpg',
            'views' => 0,
            'time_read' => 8,
            'etat' => true,
            'categorie_id' => 3,
            'user_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
