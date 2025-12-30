<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();
        
        // 1. Products
        Product::create([
            'name' => 'Emballage',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Emballage plastique transparent de haute qualité, idéal pour conserver et protéger vos aliments. Ce sac refermable est conçu pour maintenir la fraîcheur de vos produits, qu\'il s\'agisse de fruits, légumes, viandes ou produits secs. Sa transparence vous permet de visualiser facilement le contenu, tandis que sa fermeture hermétique prévient les fuites et les contaminations. Parfait pour une utilisation quotidienne à la maison ou pour le transport de repas. Durable et réutilisable, cet emballage est également facile à nettoyer. Disponible en différentes tailles pour s\'adapter à tous vos besoins de stockage alimentaire.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Products
        Product::create([
            'name' => 'Huile végétale 1L',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'L\'Huile Végétale RaviT est l\'allié indispensable de votre cuisine au quotidien. Raffinée et de qualité supérieure, elle est parfaite pour toutes vos préparations : friture, cuisson, assaisonnement de salades ou base pour vos sauces maison. Légère et neutre en goût, elle sublime la saveur naturelle de vos aliments sans la masquer. Essentielle pour une alimentation variée, notre huile végétale est sélectionnée pour vous offrir le meilleur pour votre santé et vos papilles. Avantages RaviT :Polyvalence : Idéale pour la friture, la cuisson et les vinaigrettes.Qualité Supérieure : Huile raffinée pour une cuisine saine.Goût Neutre : Respecte et révèle les saveurs de vos ingrédients.Accès Simplifié : Disponible à crédit pour faciliter votre ravitaillement.Utilisation :Pour la friture, les cuissons à la poêle, les marinades et les assaisonnements.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. Products
        Product::create([
            'name' => 'Boîte de sardines',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Des sardines premium pêchées dans l\'Atlantique et soigneusement préparées à l\'huile végétale de qualité. Ces sardines entières, sans arêtes principales, sont riches en oméga-3, protéines et calcium, essentiels pour une alimentation équilibrée. Chaque boîte de 125g contient 3 à 4 sardines moyennes, parfaitement conservées dans une huile légère qui préserve leur saveur naturelle. Idéales pour les apéritifs, salades ou plats chauds, elles apportent une touche gourmande et saine à vos repas. Faciles à ouvrir et à consommer, ces sardines sont un choix pratique et nutritif pour toute la famille. Profitez de la qualité RaviT pour vos moments de partage et de convivialité.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4. Products
        Product::create([
            'name' => 'Spaghetti 500g',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Pâtes alimentaires longues de qualité supérieure, fabriquées à partir de semoule de blé dur 100% naturelle selon la tradition italienne. Ces spaghettis de calibre classique (n°5) offrent une texture parfaite et une tenue optimale à la cuisson. Le paquet de 500g, conditionné dans un emballage carton recyclable, contient suffisamment de pâtes pour 4 à 5 portions généreuses. Leur couleur dorée uniforme et leur surface lisse témoignent de la qualité de la semoule utilisée. Temps de cuisson idéal : 8-10 minutes pour obtenir une texture "al dente" parfaite. Riches en glucides complexes, ces pâtes constituent une excellente source d\'énergie durable pour toute la famille. Elles s\'accommodent parfaitement avec toutes les sauces : bolognaise, carbonara, napolitaine ou simplement à l\'huile d\'olive et à l\'ail. Sans colorants ni conservateurs, elles conviennent aux végétariens et se conservent facilement dans un endroit sec. Format économique idéal pour les repas quotidiens et les réceptions.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5. Products
        Product::create([
            'name' => 'Savon antiseptique',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Savon antibactérien haute performance formulé spécialement pour l\'hygiène corporelle quotidienne et la protection contre les germes. Ce savon dermatologiquement testé combine efficacité antiseptique et douceur pour la peau grâce à sa formulation enrichie en agents hydratants naturels. Sa mousse généreuse et crémeuse nettoie en profondeur tout en préservant l\'équilibre naturel de l\'épiderme. Actif contre 99,9% des bactéries courantes, il convient parfaitement aux mains, visage et corps. Son parfum frais et discret laisse une sensation de propreté durable sans agresser les peaux sensibles. Enrichi en glycérine et extraits d\'aloès, il prévient le dessèchement cutané même en cas d\'usage fréquent. Format pratique de 90g avec rainure anti-glisse pour une prise en main sécurisée. Recommandé par les professionnels de santé pour son efficacité prouvée. Convient à toute la famille, y compris les enfants de plus de 3 ans. Biodégradable et respectueux de l\'environnement.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6. Products
        Product::create([
            'name' => 'Sucre St Louis',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le sucre en cubes&nbsp;<span style="font-weight: 700;">Saint Louis</span>, un classique de la douceur, est l\'allié parfait pour sucrer vos boissons chaudes et vos préparations. Chaque cube, pur et compact, se dissout rapidement et uniformément, garantissant une touche sucrée sans effort. Idéal pour doser facilement votre café, thé ou toute autre boisson, il est également un ingrédient pratique pour vos recettes de pâtisserie. Avec le sucre en cubes&nbsp;<span style="font-weight: 700;">Saint Louis</span>, profitez de la qualité et de la simplicité pour adoucir votre quotidien.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 7. Products
        Product::create([
            'name' => 'Farine de maïs 1kg',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<div _ngcontent-ng-c1796427941="" class="markdown markdown-main-panel enable-updated-hr-color" id="model-response-message-contentr_fc6f4ba56c06cd9f" dir="ltr" style="--animation-duration: 400ms; --fade-animation-function: linear; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; color: rgb(27, 28, 29); columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; font-family: &quot;Google Sans Text&quot;, sans-serif !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="background-color: rgba(0, 0, 0, 0);">Découvrez notre Farine de Maïs , un ingrédient essentiel pour la cuisine de tous les jours. Riche en énergie et naturellement sans gluten, elle est idéale pour préparer de délicieuses pâtes, bouillies, beignets, ou pour épaissir vos sauces. Issue d\'une sélection rigoureuse de grains de maïs, notre farine vous garantit une texture fine et une saveur authentique pour des plats toujours réussis. Un indispensable à avoir dans votre garde-manger !</span></p><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Avantages :</b></p><ul style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 27px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; padding-inline-start: 32px; line-height: 1.15 !important;"><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Qualité Supérieure :</b> Farine de maïs pure, finement moulue.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto 
                repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Polyvalence :</b> Parfaite pour une multitude de recettes salées et sucrées.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Énergie Naturelle :</b> Contribue à une alimentation équilibrée et énergisante.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Disponible à Crédit :</b> Gérez votre budget facilement grâce à notre solution de paiement différé.</p></li></ul><p style="padding-top: 0px; padding-bottom: 0px; line-height: 1.15 !important;">Utilisation :</p><p style="padding-top: 0px; padding-bottom: 0px; line-height: 1.15 !important;">Idéale pour la confection de foufous, akassa, galettes, et comme épaississant.</p><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; 
                opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Poids / Quantité :</b> (À préciser, ex: 1kg, 2kg, 5kg etc)</p></div>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 8. Products
        Product::create([
            'name' => 'Sucre en poudre 1kg',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Sucre blanc raffiné de première qualité, cristallisé et broyé pour obtenir une poudre fine et homogène. Ce sucre pur à 99,9% est obtenu par raffinage de cannes à sucre sélectionnées, garantissant une saveur sucrée parfaite et une dissolution rapide. Conditionné dans un sachet étanche de 1kg avec fermeture hermétique, il préserve sa blancheur éclatante et sa texture poudrée. Indispensable en cuisine et pâtisserie, il s\'incorpore facilement dans toutes vos préparations : gâteaux, biscuits, crèmes, boissons chaudes et froides. Sa finesse permet un dosage précis et une répartition uniforme dans vos mélanges. Source d\'énergie immédiate, il est idéal pour les sportifs et les personnes actives. Compatible avec tous régimes alimentaires classiques, il se conserve indéfiniment dans un endroit sec. Son pouvoir sucrant optimal permet d\'économiser les quantités tout en gardant le même goût. Format pratique pour la consommation familiale quotidienne. Produit 100% naturel sans additifs ni conservateurs.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 9. Products
        Product::create([
            'name' => 'Boîte de lait concentré sucré (cèbon)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Le Lait Concentré Sucré Cèbon est une touche de gourmandise et de richesse pour toutes vos préparations. Idéal pour sucrer et apporter une texture onctueuse à votre café, thé, ou pour concocter de délicieux desserts comme les flans, les crèmes glacées et les pâtisseries. Sa formule enrichie en vitamines (A, B1 &amp; D3) en fait un choix nutritif pour toute la famille. Avec Cèbon, savourez la qualité et la tradition d\'un lait concentré qui transforme chaque moment en une expérience douce et savoureuse.</p><p><b>Avantages Cèbon :</b></p><ul><li><p><b>Riche et Onctueux :</b> Idéal pour une texture crémeuse dans vos plats.</p></li><li><p><b>Enrichi en Vitamines :</b> Apporte des nutriments essentiels.</p></li><li><p><b>Goût Délicieux :</b> Une douceur appréciée par tous.</p></li><li><p><b>Polyvalent :</b> Parfait pour boissons et desserts.</p></li></ul><p><b>Utilisation :</b> À mélanger dans les boissons chaudes, à incorporer dans les desserts ou à consommer tel quel.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 10. Products
        Product::create([
            'name' => 'Sel iodé 500g',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Sel de table fin iodé, récolté dans les salines marines et enrichi en iode pour répondre aux besoins nutritionnels essentiels. Ce sel blanc cristallin de haute pureté est soigneusement traité et raffiné pour éliminer toutes impuretés tout en préservant ses minéraux naturels. Conditionné dans un sachet étanche de 500g avec fermeture zip, il reste parfaitement sec et coulant même en climat humide. L\'iode ajouté prévient les carences thyroïdiennes et contribue au bon développement cognitif, particulièrement important pour les enfants et femmes enceintes. Sa granulométrie fine permet une dissolution rapide et un dosage précis dans tous vos plats. Indispensable en cuisine pour rehausser les saveurs, conserver les aliments et préparer les saumures. Convient parfaitement pour l\'assaisonnement des viandes, poissons, légumes et la préparation du pain. Format familial économique avec une durée de conservation illimitée dans un endroit sec. Conforme aux normes sanitaires internationales et recommandé par les professionnels de santé.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // 
        // 
        // 
        // 
        // 
        // 
        // 

       
        // 11. Products
        Product::create([
            'name' => 'Mayonnaise Mevia',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<span style="font-weight: bold; color: rgb(118, 118, 118); font-family: Arial, sans-serif; font-size: 14px;">Onctueuse et aérienne, la vraie mayonnaise aux oeufs Mevia</span><span style="color: rgb(71, 71, 71); font-family: Arial, sans-serif; font-size: 14px;">&nbsp;apporte un nuage de goût et de&nbsp;</span><span style="color: rgb(71, 71, 71); font-family: Arial, sans-serif; font-size: 14px;">bonheur à votre plat</span>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 12. Products
        Product::create([
            'name' => 'Thé Lipton Yellow Label',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Commencez votre journée avec une tasse revigorante de Thé Lipton Yellow Label . Reconnu dans le monde entier, ce mélange unique de thés noirs sélectionnés vous offre une saveur riche et un arôme exceptionnel. Parfait pour une pause relaxante à tout moment de la journée, le thé Lipton est une source naturelle d\'antioxydants et contribue à votre bien-être. Sa préparation simple en fait un incontournable pour les amateurs de thé qui recherchent à la fois la qualité et un goût équilibré.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Saveur Riche et Équilibrée :</b> Un mélange classique qui a fait ses preuves.</p></li><li><p><b>Source Naturelle :</b> Riche en antioxydants pour votre bien-être.</p></li><li><p><b>Rapidité et Simplicité :</b> Un sachet de thé facile à infuser.</p></li><li><p><b>Accessibilité :</b> Obtenez votre thé Lipton préféré à crédit via l\'application RaviT.</p></li></ul><p><b>Utilisation :</b> Infuser un sachet dans de l\'eau chaude pendant 2 à 3 minutes. Ajouter du sucre, du lait ou du citron selon votre goût.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 13. Products
        Product::create([
            'name' => 'Paquet de cube d\'assaisonnement',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Cubes d\'assaisonnement concentrés aux légumes et épices, spécialement conçus pour rehausser la saveur de tous vos plats traditionnels et modernes. Cette boîte de 12 cubes de 10g chacun contient un mélange harmonieux d\'extraits de légumes déshydratés, sel, épices sélectionnées et exhausteurs de goût naturels. Chaque cube se dissout rapidement dans l\'eau bouillante pour créer un bouillon savoureux en quelques minutes. Idéal pour préparer soupes, sauces, riz, pâtes, ragoûts et marinade de viandes. Sa formulation équilibrée apporte un goût authentique sans masquer les saveurs naturelles des ingrédients. Enrichi en vitamines et minéraux, il contribue à une alimentation plus savoureuse et nutritive. L\'emballage aluminium individuel de chaque cube préserve la fraîcheur et facilite le dosage. Un cube suffit pour 500ml de liquide. Sans colorants artificiels ni MSG, il respecte les exigences alimentaires les plus strictes. Format économique pour usage quotidien en famille ou préparation de grandes quantités.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 14. Products
        Product::create([
            'name' => 'Savon liquide 500ml',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Savon liquide antibactérien premium pour les mains, formulé avec des agents nettoyants doux et des actifs antiseptiques pour une hygiène parfaite au quotidien. Ce flacon pompe de 500ml contient une lotion onctueuse enrichie en glycérine naturelle et extraits d\'aloe vera pour prévenir le dessèchement cutané. Sa formule pH neutre respecte l\'équilibre naturel de la peau tout en éliminant 99,9% des germes et bactéries. La mousse généreuse et crémeuse procure une sensation de propreté immédiate avec un parfum délicat et frais. Idéal pour la cuisine, salle de bain, bureau et tous lieux nécessitant une hygiène rigoureuse. Le flacon ergonomique avec pompe doseuse permet une utilisation pratique et économique. Convient à toute la famille, y compris les mains sensibles et usage fréquent. Dermatologiquement testé et approuvé par les professionnels de santé. Biodégradable et respectueux de l\'environnement. Format familial économique pour plusieurs mois d\'utilisation intensive.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 15. Products
        Product::create([
            'name' => 'Tapioca (500g)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Découvrez notre Tapioca, une fécule délicate et polyvalente issue de la racine de manioc, parfaite pour créer de délicieux desserts. Naturellement sans gluten et facile à digérer, le tapioca est un ingrédient apprécié pour sa texture unique et sa capacité à apporter une consistance onctueuse à vos préparations, sans altérer leur saveur. Idéal pour les bouillies pour enfants, les perles du Japon dans le lait de coco, ou comme agent liant dans vos recettes salées et sucrées.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Naturellement Sans Gluten :</b> Convient aux régimes spécifiques.</p></li><li><p><b>Texture Onctueuse :</b> Apporte de l\'épaisseur et de la douceur à vos plats.</p></li><li><p><b>Polyvalence Culinaire :</b> Idéal pour les entrées, plats et desserts.</p></li><li><p><b>Facilité d\'Accès :</b> Obtenez votre tapioca à crédit via l\'application RaviT.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 16. Products
        Product::create([
            'name' => 'Farine de manioc(GARI)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>La Farine de Manioc, également connu sous le nom de GARI, est un aliment de base traditionnel et polyvalent, parfait pour enrichir vos préparations culinaires. Naturellement sans gluten et riche en amidon, il est l\'ingrédient idéal pour confectionner des plats africains authentiques comme le Eba, l\'Attiéké ou pour épaissir vos soupes et sauces. Sa texture fine et son goût légèrement acidulé en font une base excellente pour de nombreuses recettes. Idéal à se faire délayer .</p><p><b>Avantages :</b></p><ul><li><p><b>Authenticité Culinaire :</b> Base parfaite pour des plats traditionnels.</p></li><li><p><b>Naturellement Sans Gluten :</b> Convient aux régimes spécifiques.</p></li><li><p><b>Énergie Durable :</b> Riche en glucides pour vous soutenir tout au long de la journée.</p></li><li><p><b>Paiement Facilité :</b> Accédez à vos essentiels de cuisine à crédit.</p></li></ul><p><b>Utilisation :</b> Préparation d\'Eba, Attiéké, ou comme agent épaississant. Peut également être consommé instantanément avec de l\'eau froide et du sucre.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 17. Products
        Product::create([
            'name' => 'Piment en Poudre 50g',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<div _ngcontent-ng-c1796427941="" class="markdown markdown-main-panel enable-updated-hr-color" id="model-response-message-contentr_f995a2c7f4f6943f" dir="ltr" style="--animation-duration: 400ms; --fade-animation-function: linear; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; color: rgb(27, 28, 29); columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; font-family: &quot;Google Sans Text&quot;, sans-serif !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="background-color: rgba(0, 0, 0, 0);">Rehaussez vos plats avec l\'intensité et la saveur vibrante de notre Piment en Poudre RaviT. Sélectionné avec soin pour sa qualité et son piquant équilibré, ce piment moulu est l\'ingrédient parfait pour donner du caractère à toutes vos créations culinaires, des ragoûts aux grillades en passant par les marinades et les sauces. Il apporte une touche chaleureuse et relevée, stimulant les papilles. Indispensable pour les amateurs de sensations fortes et les cuisiniers souhaitant ajouter une profondeur épicée à leurs recettes.</span></p><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Avantages :</b></p><ul style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 27px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; padding-inline-start: 32px; line-height: 1.15 !important;"><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; 
                display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Saveur Intense :</b> Un piquant relevé qui éveille les sens.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Qualité Supérieure :</b> Piment moulu finement pour une dissolution parfaite.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Polyvalence :</b> Idéal pour assaisonner viandes, poissons, légumes, et sauces.</p></li></ul><p style="padding-top: 0px; padding-bottom: 0px; line-height: 1.15 !important;">Utilisation :</p><p style="padding-top: 0px; padding-bottom: 0px; line-height: 1.15 !important;">À utiliser selon vos préférences pour pimenter vos plats. Ajuster la quantité en fonction du niveau de piquant désiré.</p><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><b style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; display: inline; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Poids / Quantité :&nbsp;</b>50g, 100g, 200g, 500g et 1kg</p><p style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: 
                none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><br></p></div>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 18. Products
        Product::create([
            'name' => 'Épices en Poudre Mélangées',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Sublimez vos plats avec notre mélange d\'Épices en Poudre , une sélection harmonieuse d\'épices finement moulues pour parfumer toutes vos créations culinaires. Que ce soit pour les viandes, les poissons, les légumes, les sauces ou les marinades, ce mélange équilibré apporte une richesse de saveurs et d\'arômes qui transformeront chaque repas en une expérience gustative unique. Pratique et facile à utiliser, il est l\'allié idéal des cuisiniers pressés ou désireux d\'explorer de nouvelles saveurs sans multiplier les bocaux.</p><p><b>Avantages&nbsp; :</b></p><ul><li><p><b>Mélange Équilibré :</b> Une combinaison parfaite d\'épices pour toutes vos recettes.</p></li><li><p><b>Saveurs Riches :</b> Apporte profondeur et caractère à chaque plat.</p></li><li><p><b>Gain de Temps :</b> Un seul produit pour assaisonner efficacement.</p></li><li><p><b>Disponibilité à Crédit :</b> Accédez facilement à vos assaisonnements essentiels.</p></li></ul><p><b>Utilisation :</b> Ajoutez selon vos goûts à vos viandes, poissons, légumes, riz ou sauces. Idéal pour les grillades, les ragoûts et les plats mijotés.</p><p><b>Poids / Quantité :</b>&nbsp;50,100g, 200g</p><p></p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 19. Products
        Product::create([
            'name' => 'Voandzou',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Découvrez la richesse et la saveur authentique du Voandzou , une légumineuse nutritive également connue sous le nom de pois de terre ou pois bambara. Cultivé avec soin, notre Voandzou est une excellente source de protéines végétales, de fibres et d\'énergie, idéal pour une alimentation équilibrée et diversifiée. Préparez le en ragoût, en purée, ou en accompagnement de vos plats favoris pour une expérience gustative traditionnelle et réconfortante.&nbsp;</p><p><b>Avantages&nbsp; :</b></p><ul><li><p><b>Richesse Nutritionnelle :</b> Source de protéines, fibres et minéraux.</p></li><li><p><b>Goût Authentique :</b> Saveur caractéristique appréciée dans de nombreuses cuisines.</p></li><li><p><b>Polyvalence Culinaire :</b> Se prête à diverses préparations (ragoûts, bouillies, accompagnements).</p></li><li><p><b>Accès Simplifié :</b> Disponible à crédit pour faciliter votre quotidien.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // 20. Products
        Product::create([
            'name' => 'Haricot Blanc',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Découvrez nos Haricots Blancs , une légumineuse nutritive et polyvalente, indispensable pour une cuisine saine et savoureuse. Provenant du Bénin en Afrique de l\'Ouest, nos haricots blancs sont rigoureusement sélectionnés pour leur qualité. Riches en protéines végétales, en fibres et en minéraux, ils sont parfaits pour vos ragoûts, soupes, salades et accompagnements. Leur texture crémeuse et leur capacité à absorber les saveurs en font un ingrédient de choix pour des plats consistants et réconfortants. Avec RaviT, facilitez vous l\'accès à cet aliment de base essentiel pour une alimentation équilibrée, directement issu de nos terroirs.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Haute Valeur Nutritionnelle :</b> Excellente source de protéines et de fibres.</p></li><li><p><b>Origine Certifiée :</b> Haricots blancs du Bénin, gage de qualité.</p></li><li><p><b>Polyvalence Culinaire :</b> Idéal pour une multitude de recettes.</p></li><li><p><b>Aliment Saiettant :</b> Contribue à une sensation de plénitude durable.</p></li><li><p><b>Achat Facilité :</b> Disponible à crédit pour gérer votre budget sans souci.</p></li></ul><p><b>Utilisation :</b> À faire tremper avant cuisson. Parfaits pour les cassoulets, les soupes de légumes, les salades composées ou en accompagnement.</p><p><b>Poids / Quantité :</b>&nbsp;500G,1 KG</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        // 21. Products
        Product::create([
            'name' => 'Haricot Rouge',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p><p>Découvrez les Haricots Rouges , une légumineuse emblématique, appréciée pour sa richesse nutritive et sa texture fondante. Excellente source de protéines végétales, de fibres, de fer et de nombreux autres minéraux, nos haricots rouges sont parfaits pour des plats copieux et énergisants. Ils sont l\'ingrédient phare de vos chilis con carne, ragoûts épicés, salades colorées ou accompagnements nourrissants. Avec leur saveur douce et leur belle couleur, ils apporteront une touche gourmande et nutritive à toutes vos recettes.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Richesse Nutritionnelle :</b> Protéines, fibres, fer essentiels pour votre vitalité.</p></li><li><p><b>Saveur et Texture :</b> Goût doux et texture crémeuse après cuisson.</p></li><li><p><b>Polyvalence Culinaire :</b> Idéal pour les cuisines du monde entier.</p></li><li><p><b>Accès Facilité :</b> Achetez vos haricots rouges préférés à crédit avec RaviT.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  22. Products
        Product::create([
            'name' => 'Riz Pointinini',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Découvrez le Riz Pointinini RaviT, un riz de qualité supérieure, caractérisé par ses grains longs et fins. Idéal pour toutes vos préparations, il cuit parfaitement pour un résultat toujours léger et aérien. Que ce soit pour accompagner vos sauces, vos plats en sauce, ou pour des salades de riz fraîches, le Riz Pointinini RaviT est le choix par excellence pour une cuisine quotidienne savoureuse et facile. Riche en énergie, il est la base essentielle de nombreux repas équilibrés pour toute la famille.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Grains Fins et Longs :</b> Pour une cuisson homogène et un riz léger.</p></li><li><p><b>Polyvalence :</b> Parfait pour divers plats, de l\'accompagnement aux salades.</p></li><li><p><b>Source d\'Énergie :</b> Un aliment de base nutritif pour votre quotidien.</p></li><li><p><b>Accès Facilité :</b> Obtenez votre Riz Pointinini à crédit grâce à RaviT.</p></li></ul><p><b>Utilisation :</b> Rincer avant cuisson. Faire bouillir dans l\'eau salée jusqu\'à absorption complète ou selon la texture désirée.</p><p><b>Poids / Quantité :</b> (À préciser, ex: 1kg, 5kg, 10kg,25kg,50kg)</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  23. Products
        Product::create([
            'name' => 'Nouilles Instantanées',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p style="margin-right: 0px; margin-bottom: 16px; margin-left: 0px; color: rgb(27, 28, 29); font-family: &quot;Google Sans Text&quot;, sans-serif; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); animation: 0s ease 0s 1 normal none running none; appearance: none; border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="background-color: rgba(0, 0, 0, 0);">Pour un repas rapide et savoureux, optez pour les Nouilles Instantanées RaviT ! Prêtes en quelques minutes, elles sont la solution idéale pour les moments où le temps est compté. Parfaites pour une pause déjeuner, un en-cas ou un dîner facile, nos nouilles vous offrent une texture agréable et un bouillon aromatique. Ajoutez vos légumes frais ou protéines pour personnaliser votre bol et créer un plat encore plus complet et délicieux. La simplicité et la rapidité au service de votre faim !</span></p><p style="margin-right: 0px; margin-bottom: 8px; margin-left: 0px; color: rgb(27, 28, 29); font-family: &quot;Google Sans Text&quot;, sans-serif; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); animation: 0s ease 0s 1 normal none running none; appearance: none; border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="font-weight: 700; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Avantages RaviT :</span></p><ul style="padding: 0px 0px 0px 27px; margin-right: 0px; margin-bottom: 16px; margin-left: 0px; color: rgb(27, 28, 29); font-family: &quot;Google Sans Text&quot;, sans-serif; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); animation: 0s ease 0s 1 normal none running none; appearance: none; border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; padding-inline-start: 32px; line-height: 1.15 !important;"><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="margin-right: 0px; margin-bottom: 8px; margin-left: 0px; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="font-weight: 700; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Rapidité :</span>&nbsp;Prêtes en seulement quelques minutes.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="margin-right: 0px; margin-bottom: 8px; margin-left: 0px; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="font-weight: 700; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll 
            padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Praticité :</span>&nbsp;Idéales pour les repas express ou les en-cas.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="margin-right: 0px; margin-bottom: 8px; margin-left: 0px; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="font-weight: 700; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Saveur Agréable :</span>&nbsp;Un bouillon savoureux pour satisfaire vos papilles.</p></li><li style="animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 8px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;"><p style="margin-right: 0px; margin-bottom: 8px; margin-left: 0px; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; float: none; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px 0px 0px 4px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; line-height: 1.15 !important;"><span style="font-weight: 700; animation: 0s ease 0s 1 normal none running none; appearance: none; background: none 0% 0% / auto repeat scroll padding-box border-box rgba(0, 0, 0, 0); border: 0px none rgb(27, 28, 29); inset: auto; clear: none; clip: auto; columns: auto; contain: none; container: none; content: normal; cursor: auto; cx: 0px; cy: 0px; d: none; direction: ltr; fill: rgb(0, 0, 0); filter: none; flex: 0 1 auto; gap: normal; hyphens: manual; interactivity: auto; isolation: auto; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; marker: none; mask: none; offset: normal; opacity: 1; order: 0; outline: rgb(27, 28, 29) none 0px; overlay: none; padding: 0px; page: auto; perspective: none; position: static; quotes: auto; r: 0px; resize: none; rotate: none; rx: auto; ry: auto; scale: none; speak: normal; stroke: none; transform: none; transition: all; translate: none; visibility: visible; x: 0px; y: 0px; zoom: 1; margin-top: 0px !important; line-height: 1.15 !important;">Accessibilité :</span>&nbsp;Commandez vos nouilles instantanées à crédit avec RaviT.</p></li></ul><p style="color: rgb(27, 28, 29); font-family: &quot;Google Sans Text&quot;, sans-serif; padding-top: 0px; padding-bottom: 0px; line-height: 1.15 !important;">Utilisation :</p><p style="color: rgb(27, 28, 29); font-family: &quot;Google Sans Text&quot;, sans-serif; padding-top: 0px; padding-bottom: 0px; line-height: 1.15 !important;">Faire bouillir de l\'eau, ajouter les nouilles et l\'assaisonnement. Laisser mijoter quelques minutes. Servir chaud.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  24. Products
        Product::create([
            'name' => 'Macaroni',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Les Macaroni&nbsp; sont des pâtes alimentaires classiques, adorées par toute la famille. Fabriquées à partir de semoule de blé dur de qualité supérieure, elles offrent une texture ferme et délicieuse après cuisson. Idéales pour une multitude de plats, des gratins crémeux aux salades de pâtes rafraîchissantes, en passant par les soupes réconfortantes, nos macaroni sont la base parfaite pour des repas nutritifs et faciles à préparer. Un essentiel du placard pour des repas gourmands au quotidien.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Qualité Supérieure :</b> Pâtes de semoule de blé dur.</p></li><li><p><b>Texture Parfaite :</b> Al dente après cuisson pour un plaisir garanti.</p></li><li><p><b>Polyvalence Culinaire :</b> Idéales pour gratins, soupes et accompagnements.</p></li><li><p><b>Accès Facilité :</b> Commandez vos macaroni à crédit via l\'application RaviT.</p></li></ul><p><b>Utilisation :</b> Faire bouillir dans l\'eau salée pendant 8 à 10 minutes, ou jusqu\'à la cuisson désirée. Égoutter et servir avec votre sauce préférée.</p><p><br></p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  25. Products
        Product::create([
            'name' => 'Biscuits cabin',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Les Biscuits Yale Cabin RaviT sont le goûter idéal pour toute la famille. Ces biscuits secs et croquants, à la saveur légèrement sucrée, sont parfaits pour accompagner votre thé ou votre café, ou simplement pour une pause gourmande à tout moment de la journée. Légers et nourrissants, ils sont une excellente source d\'énergie pour vos enfants à l\'école ou pour un en-cas rapide entre deux activités. La simplicité et le goût de ces biscuits en font un classique indémodable. Avantages RaviT : Texture Croquante : Parfaits pour le goûter ou les pauses. Goût Doux et Agréable : Apprécié par les petits et les grands. Source d\'Énergie : Un en-cas nutritif et léger. Accès Facilité : Commandez vos biscuits préférés à crédit avec RaviT. Utilisation : À consommer seuls ou accompagnés de thé, café, lait, ou de votre boisson préférée.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  26. Products
        Product::create([
            'name' => 'Huile de palme(rouge) 1L',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>L\'Huile Végétale RaviT est l\'allié indispensable de votre cuisine au quotidien. Raffinée et de qualité supérieure, elle est parfaite pour toutes vos préparations : friture, cuisson, assaisonnement de salades ou base pour vos sauces maison. Légère et neutre en goût, elle sublime la saveur naturelle de vos aliments sans la masquer. Essentielle pour une alimentation variée, notre huile végétale est sélectionnée pour vous offrir le meilleur pour votre santé et vos papilles.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Polyvalence :</b> Idéale pour la friture, la cuisson et les vinaigrettes.</p></li><li><p><b>Qualité Supérieure :</b> Huile raffinée pour une cuisine saine.</p></li><li><p><b>Goût Neutre :</b> Respecte et révèle les saveurs de vos ingrédients.</p></li><li><p><b>Accès Simplifié :</b> Disponible à crédit pour faciliter votre ravitaillement.</p></li></ul><p><b>Utilisation :</b> Pour la friture, les cuissons à la poêle, les marinades et les assaisonnements.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  27. Products
        Product::create([
            'name' => 'Couscous',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Le Couscous est une semoule de blé dur de haute qualité, un aliment de base polyvalent et apprécié dans de nombreuses cuisines. Ses grains fins et légers cuisent rapidement à la vapeur pour un résultat aéré et savoureux. Idéal pour accompagner vos ragoûts, tajines, ou pour servir de base à des salades fraîches et nutritives, notre couscous est l\'allié parfait pour des repas délicieux et faciles à préparer. Il est une excellente source d\'énergie pour soutenir votre quotidien.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Texture Légère :</b> Grains fins qui restent aériens après cuisson.</p></li><li><p><b>Rapidité :</b> Prêt en quelques minutes pour des repas express.</p></li><li><p><b>Polyvalence :</b> S\'adapte aussi bien aux plats chauds qu\'aux salades froides.</p></li><li><p><b>Accès Facilité :</b> Obtenez votre couscous à crédit via l\'application RaviT.</p></li></ul><p><b>Utilisation :</b> À préparer à la vapeur ou à l\'eau bouillante. Servir en accompagnement de viande, de légumes ou en plat principal.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  28. Products
        Product::create([
            'name' => 'Tomate concentrée',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>La Tomate Concentrée&nbsp; est l\'ingrédient secret pour intensifier la saveur de vos plats. Fabriquée à partir de tomates mûries au soleil et concentrées avec soin, elle apporte une couleur riche et un goût profond à toutes vos préparations. Idéale pour les sauces, les ragoûts, les soupes, les plats mijotés ou les pâtes, notre concentré de tomate est un allié culinaire incontournable pour des saveurs authentiques et appétissantes. Facile à utiliser, il est un essentiel dans chaque cuisine.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Saveur Intense :</b> Concentré de tomates pour un goût riche et profond.</p></li><li><p><b>Couleur Vibrante :</b> Améliore l\'apparence de vos plats.</p></li><li><p><b>Polyvalence Culinaire :</b> Parfait pour sauces, ragoûts et bien plus.</p></li><li><p><b>Accessibilité :</b> Obtenez votre tomate concentrée à crédit via l\'application RaviT.</p></li></ul><p><b>Utilisation :</b> À diluer dans de l\'eau ou à incorporer directement dans vos sauces et plats mijotés.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  29. Products
        Product::create([
            'name' => 'Riz parfumé 5kg',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">&nbsp;Le Riz Parfumé 5KG&nbsp; est une invitation au voyage culinaire, offrant un arôme délicat et une saveur exquise à tous vos repas. Issu de grains soigneusement sélectionnés, ce riz se distingue par son parfum naturellement floral et sa texture légère après cuisson. Idéal pour accompagner vos plats asiatiques, vos currys, vos viandes en sauce ou simplement pour être dégusté nature, il apporte une touche d\'élégance et de raffinement à votre table. Le riz parfumé RaviT est la promesse de moments gourmands et d\'une qualité constante pour toute la famille.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Arôme Délicat :</b> Parfum naturellement floral et agréable.</p></li><li><p data-path-to-node="6,1,0"><b>Texture Légère :</b> Grains longs et moelleux après cuisson.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Parfait pour une cuisine variée, des plats exotiques aux classiques.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre riz parfumé à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Rincer le riz avant cuisson. Faire cuire dans de l\'eau bouillante salée ou selon la méthode d\'absorption pour préserver son arôme.</p><p data-path-to-node="8"><b>Poids :</b> 5KG</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  30. Products
        Product::create([
            'name' => 'Riz ordinaire de qualité supérieure 25KG',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<b>Riz ordinaire de qualité supérieure 25KG</b>,',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

       
        //  31. Products
        Product::create([
            'name' => 'Riz ordinaire de qualité supérieure 50 KG',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Riz ordinaire de qualité supérieure 50 KG',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  32. Products
        Product::create([
            'name' => 'Lait concentré sucré',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Descriptions',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  33. Products
        Product::create([
            'name' => 'Épices (Mélange d\'épices)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Le Mélange d\'Épices RaviT est votre allié secret pour transformer chaque plat en une expérience culinaire inoubliable. Composé d\'une sélection harmonieuse d\'épices soigneusement moulues, ce mélange apporte profondeur, arôme et une explosion de saveurs à toutes vos recettes. Idéal pour assaisonner les viandes, les poissons, les légumes, les sauces et les marinades, il est conçu pour simplifier votre cuisine tout en garantissant un goût riche et authentique. Avec le mélange d\'épices RaviT, donnez du caractère à vos plats et éveillez vos papilles.</p><p><b>Avantages RaviT :</b></p><ul><li><p><b>Saveurs Riches :</b> Un équilibre parfait d\'épices pour sublimer vos plats.</p></li><li><p><b>Polyvalence :</b> Idéal pour une grande variété de cuisines et de préparations.</p></li><li><p><b>Praticité :</b> Un mélange prêt à l\'emploi pour gagner du temps.</p></li><li><p><b>Accès Facilité :</b> Obtenez votre mélange d\'épices à crédit via l\'application RaviT.</p></li></ul><p><b>Utilisation :</b> Utiliser selon votre goût pour assaisonner viandes, poissons, légumes, riz, soupes et sauces.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  34. Products
        Product::create([
            'name' => 'Savon en poudre',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Savon en poudre',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  35. Products
        Product::create([
            'name' => 'Petits pois en boîte',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Les Petits Pois en Boîte sont un incontournable pour des repas rapides, nutritifs et savoureux. Sélectionnés avec soin et cueillis à maturité, nos petits pois sont préparés et mis en conserve pour préserver leur fraîcheur, leur texture tendre et leur goût naturellement sucré. Prêts à l\'emploi, ils sont parfaits pour agrémenter vos salades, accompagner vos plats de viande ou de poisson, ou enrichir vos soupes et gratins. Avec les Petits Pois en Boîte RaviT, apportez facilement une touche de verdure et de bienfaits à votre table.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Fraîcheur Conservée :</b> Goût et texture préservés.</p></li><li><p data-path-to-node="6,1,0"><b>Prêts à l\'Emploi :</b> Faciles et rapides à intégrer à vos recettes.</p></li><li><p data-path-to-node="6,2,0"><b>Nutritifs :</b> Source de fibres et de vitamines.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez vos petits pois à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b>
            Égoutter avant utilisation. Peut être consommé froid en salade, ou réchauffé pour accompagner divers plats.</p><p data-path-to-node="8"></p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  36. Products
        Product::create([
            'name' => 'Pâte d\'arachide',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">La Pâte d\'Arachide RaviT est une préparation onctueuse et riche en saveur, idéale pour de multiples usages culinaires. Fabriquée à partir d\'arachides sélectionnées avec soin, elle offre une texture lisse et un goût authentique qui ravira les palais. Parfaite pour accompagner vos tartines au petit déjeuner, pour lier vos sauces salées, ou pour créer des desserts gourmands, elle est une excellente source d\'énergie et de protéines végétales. Avec la pâte d\'arachide RaviT, ajoutez une touche d\'originalité et de nutrition à vos repas.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Goût Authentique :</b> Riche en saveur d\'arachide naturelle.</p></li><li><p data-path-to-node="6,1,0"><b>Texture Onctueuse :</b> Facile à étaler et à mélanger.</p></li><li><p data-path-to-node="6,2,0"><b>Nutritive :</b> Source d\'énergie et de protéines.</p></li><li><p data-path-to-node="6,3,0"><b>Polyvalence :</b> Idéale pour le sucré et le salé.</p></li><li><p data-path-to-node="6,4,0"><b>Accès Facilité :</b> Obtenez votre pâte d\'arachide à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b>
            À consommer sur du pain, des biscottes, dans des sauces africaines (comme le mafé), ou incorporée dans des pâtisseries.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  37. Products
        Product::create([
            'name' => 'Savon de toilette',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="3">&nbsp;Savon de Toilette RaviT</p><p data-path-to-node="4"><b>Description :</b>
                Le Savon de Toilette RaviT est conçu pour prendre soin de votre peau au quotidien. Sa formule douce, enrichie en agents hydratants, nettoie délicatement tout en respectant l\'équilibre naturel de l\'épiderme. Il produit une mousse onctueuse et laisse sur votre peau une sensation de fraîcheur et un parfum agréable et subtil. Idéal pour le lavage des mains et la toilette du corps, le savon de toilette RaviT vous offre un moment de pureté et de bien-être à chaque utilisation.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Douceur Cutanée :</b> Formule respectueuse de l\'équilibre de la peau.</p></li><li><p data-path-to-node="6,1,0"><b>Hydratation :</b> Aide à maintenir la peau douce et souple.</p></li><li><p data-path-to-node="6,2,0"><b>Parfum Agréable :</b> Laisse une senteur fraîche et délicate.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre savon de toilette à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b>
                Faire mousser sur peau humide, puis rincer abondamment. Convient pour le corps et les mains.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  38. Products
        Product::create([
            'name' => 'Savon de lessive',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Le Savon de Lessive&nbsp; est votre allié traditionnel et puissant pour un linge d\'une propreté éclatante. Reconnu pour son efficacité redoutable contre les taches tenaces et la saleté incrustée, il est idéal pour le lavage à la main des vêtements de toute la famille. Sa formule classique dégraisse, assainit et laisse un parfum de propre caractéristique. Économique et durable, le savon de lessive RaviT est un incontournable pour un entretien du linge en profondeur.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Efficacité Maximale :</b> Puissant contre les taches et la saleté.</p></li><li><p data-path-to-node="6,1,0"><b>Format Durable :</b> Économique pour un usage fréquent.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéal pour le prélavage et le lavage à la main.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre savon de lessive à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b>
                Mouiller le linge et le savon. Frotter directement le savon sur les zones sales ou l\'ensemble du vêtement, laisser agir si nécessaire, puis rincer abondamment.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  39. Products
        Product::create([
            'name' => 'Beurre',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">&nbsp;Le Beurre RaviT est un incontournable pour les gourmets, offrant une saveur riche et une texture onctueuse inégalée. Fabriqué à partir de crème fraîche de qualité supérieure, il est parfait pour sublimer vos tartines au petit-déjeuner, dorer vos plats, et donner un moelleux incomparable à toutes vos pâtisseries. Que ce soit pour une cuisine du quotidien ou pour des créations plus élaborées, le beurre RaviT apporte une touche d\'authenticité et de délice à toutes vos préparations.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Goût Riche :</b> Saveur authentique de crème fraîche.</p></li><li><p data-path-to-node="6,1,0"><b>Texture Crémeuse :</b> Facile à étaler et à incorporer.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéal pour la cuisine, la pâtisserie et le petit-déjeuner.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre beurre à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b>
                À utiliser pour tartiner, cuisiner (sauter, dorer), et pour toutes vos recettes de pâtisserie.</p><p data-path-to-node="8"></p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        //  40. Products
        Product::create([
            'name' => 'Piment séché en sachet',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Le Piment Séché en Sachet RaviT est l\'ingrédient idéal pour apporter une touche de chaleur et de caractère à toutes vos préparations culinaires. Sélectionné pour sa qualité et séché avec soin, ce piment conserve toutes ses saveurs intenses et son piquant caractéristique. Que vous souhaitiez relever un plat de viande, un poisson, une sauce ou une marinade, il ajoute une dimension aromatique incomparable. Le piment séché RaviT est un indispensable pour les amateurs de saveurs relevées et authentiques.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Saveur Intense :</b> Apporte du piquant et de l\'arôme à vos plats.</p></li><li><p data-path-to-node="6,1,0"><b>Qualité Supérieure :</b> Piments sélectionnés et séchés avec soin.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéal pour une multitude de recettes salées.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre piment séché à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b>
            À utiliser entier, concassé ou moulu selon le degré de piquant souhaité dans vos sauces, marinades, ragoûts ou grillades.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        
        //  41. Products
        Product::create([
            'name' => 'Tomates Séchées',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">&nbsp;Les Tomates Séchées RaviT sont une explosion de saveurs méditerranéennes, concentrées et intenses. Cueillies à maturité et séchées naturellement, elles développent un goût sucré et légèrement acidulé qui enrichit instantanément vos plats. Parfaites pour agrémenter vos salades, pâtes, pizzas, focaccias, ou pour être incorporées dans des sauces et tapenades, elles apportent une texture moelleuse et un arôme profond. Les tomates séchées RaviT sont l\'ingrédient gourmand qui invite le soleil et la richesse de la cuisine du sud dans votre assiette.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Saveur Concentrée :</b> Goût intense et sucré-acidulé.</p></li><li><p data-path-to-node="6,1,0"><b>Texture Moelleuse :</b> Agréable en bouche.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéales pour de nombreuses recettes méditerranéennes.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez vos tomates séchées à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> À consommer telles quelles, réhydratées dans de l\'huile d\'olive, ou coupées en morceaux dans vos salades, pâtes, sandwichs et sauces.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  42. Products
        Product::create([
            'name' => 'Poisson Séché',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">&nbsp;Le Poisson Séché en Sachet RaviT est une source de saveur umami et de protéines essentielles pour enrichir vos plats traditionnels. Séché selon des méthodes traditionnelles pour préserver sa richesse nutritive et son goût fumé unique, il est un ingrédient clé dans de nombreuses soupes, bouillons, sauces et plats mijotés. Sa texture se réhydrate parfaitement pendant la cuisson, libérant des arômes profonds qui donnent du corps et de la complexité à vos recettes.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Saveur Authentique :</b> Goût intense et fumé, idéal pour les plats traditionnels.</p></li><li><p data-path-to-node="6,1,0"><b>Riche en Protéines :</b> Un ajout nutritif à vos repas.</p></li><li><p data-path-to-node="6,2,0"><b>Durée de Conservation :</b> Format séché pratique pour le stockage.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre poisson séché à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Rincer et faire tremper si nécessaire avant de l\'incorporer dans les soupes, ragoûts, sauces ou légumes.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  43. Products
        Product::create([
            'name' => 'Riz Ordinaire Qualité Supérieure 1KG',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Le Riz Ordinaire Qualité Supérieure 1KG RaviT est la base parfaite pour tous vos plats quotidiens. Soigneusement sélectionné pour sa pureté et sa texture, ce riz offre une cuisson facile et un grain qui reste ferme et distinct après cuisson. Idéal pour accompagner vos sauces, viandes, poissons, ou pour préparer des plats de riz traditionnels comme le riz au gras ou le thiéboudienne, il est une source d\'énergie essentielle et un pilier de l\'alimentation. Avec le riz ordinaire RaviT, assurez-vous des repas toujours réussis et savoureux.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Qualité Supérieure :</b> Grains sélectionnés pour une cuisson parfaite.</p></li><li><p data-path-to-node="6,1,0"><b>Polyvalence :</b> Idéal pour une multitude de plats.</p></li><li><p data-path-to-node="6,2,0"><b>Source d\'Énergie :</b> Un aliment de base nutritif.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre riz à crédit via l\'application RaviT.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  44. Products
        Product::create([
            'name' => 'Farine de Cossette d\'Igname (Télibo)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">&nbsp;La Farine de Cossette d\'Igname (Télibo)&nbsp; est un produit traditionnel et authentique, idéal pour enrichir vos préparations culinaires. Obtenue à partir d\'ignames soigneusement sélectionnées, séchées et réduites en une fine poudre, cette farine se distingue par sa couleur gris foncé et sa saveur unique. Riche en glucides complexes, elle constitue une excellente source d\'énergie et est un ingrédient de base pour la préparation de mets traditionnels africains comme le "amala" ou pour épaissir des soupes et des sauces. Avec la farine de Télibo RaviT, retrouvez les saveurs du terroir et la richesse nutritionnelle d\'un aliment ancestral.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Authenticité :</b> Produit traditionnel à la saveur unique.</p></li><li><p data-path-to-node="6,1,0"><b>Riche en Énergie :</b> Source de glucides complexes.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéale pour les mets traditionnels et l\'épaississement.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre farine de Télibo à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Utiliser pour préparer des pâtes épaisses (fufu, amala), épaissir des sauces ou des soupes. Respecter les proportions de liquide pour obtenir la consistance désirée.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  45. Products
        Product::create([
            'name' => 'Galettes d\'Arachide (Klui-Klui)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="5">Les Galettes d\'Arachide (Klui-Klui) RaviT sont une collation croustillante et savoureuse, un délice traditionnel qui ravira vos papilles. Fabriquées à partir d\'arachides fraîchement moulues et assaisonnées avec soin, ces galettes offrent une texture unique et un goût authentique. Idéales pour une pause gourmande, un accompagnement de boissons ou un apéritif original, les Klui-Klui sont une excellente source d\'énergie naturelle. Plongez dans la tradition avec cette spécialité croustillante et pleine de saveur !</p><p data-path-to-node="6"><b>Avantages RaviT :</b></p><ul data-path-to-node="7"><li><p data-path-to-node="7,0,0"><b>Goût Authentique :</b> Saveur riche d\'arachide torréfiée.</p></li><li><p data-path-to-node="7,1,0"><b>Texture Croustillante :</b> Idéale pour les collations.</p></li><li><p data-path-to-node="7,2,0"><b>Source d\'Énergie :</b> Naturellement nutritive.</p></li><li><p data-path-to-node="7,3,0"><b>Accès Facilité :</b> Obtenez vos Klui-Klui à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="8"><b>Utilisation :</b> À consommer telles quelles, comme collation, apéritif, ou pour accompagner vos Gari.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  46. Products
        Product::create([
            'name' => 'Arachides Grillées en Bouteille',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Les Arachides Grillées en Bouteille sont la collation parfaite pour satisfaire vos envies de grignotage sain et savoureux. Sélectionnées avec soin et grillées à la perfection, ces arachides offrent une texture croquante et un goût richement toasté. Présentées dans une bouteille pratique et refermable, elles conservent toute leur fraîcheur et sont idéales pour emporter, partager ou simplement savourer à la maison. Riches en protéines et en fibres, elles constituent un en-cas énergétique et nutritif pour combler les petites faims à tout moment de la journée.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Goût Riche :</b> Arachides grillées pour une saveur intense et toastée.</p></li><li><p data-path-to-node="6,1,0"><b>Texture Croquante :</b> Une collation satisfaisante.</p></li><li><p data-path-to-node="6,2,0"><b>Format Pratique :</b> Bouteille refermable pour la fraîcheur et la facilité de transport.</p></li><li><p data-path-to-node="6,3,0"><b>Nutritif :</b> Source de protéines et de fibres.</p></li><li><p data-path-to-node="6,4,0"><b>Accès Facilité :</b> Obtenez vos arachides grillées à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> À consommer telles quelles comme collation, apéritif, ou à ajouter à vos salades et plats pour une touche de croquant.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  47. Products
        Product::create([
            'name' => 'Ail en Sachet',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">L\'Ail en Sachet RaviT est un indispensable de votre cuisine, offrant une saveur prononcée et aromatique qui sublime une multitude de plats. Sélectionné pour sa fraîcheur et sa qualité, cet ail est présenté dans un sachet pratique qui aide à le conserver. Qu\'il soit écrasé, haché ou coupé en lamelles, l\'ail est la base de nombreux bouillons, sauces, marinades, et apporte une profondeur gustative incomparable à vos viandes, poissons et légumes. Avec l\'ail RaviT, donnez du caractère et des bienfaits à toutes vos recettes.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Saveur Aromatique :</b> Goût puissant et caractéristique.</p></li><li><p data-path-to-node="6,1,0"><b>Qualité :</b> Ail frais et sélectionné.</p></li><li><p data-path-to-node="6,2,0"><b>Format Pratique :</b> Sachet pour une conservation facile.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre ail à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Éplucher et hacher, écraser ou couper selon les besoins de votre recette. Idéal pour les sauces, marinades, plats mijotés, viandes, poissons et légumes.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  48. Products
        Product::create([
            'name' => 'Oignon en Sachet',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">L\'Oignon en Sachet est un légume aromatique fondamental, essentiel dans presque toutes les cuisines du monde. Sélectionné pour sa fermeté et sa saveur piquante qui s\'adoucit à la cuisson, il apporte une base gustative riche à vos sauces, soupes, ragoûts et plats mijotés. Présenté en sachet pour une manipulation et une conservation aisées, l\'oignon RaviT est un ingrédient polyvalent qui rehausse le goût de vos viandes, volailles et légumes.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Base Culinaire :</b> Ingrédient essentiel pour démarrer presque toute recette.</p></li><li><p data-path-to-node="6,1,0"><b>Qualité :</b> Oignons fermes et savoureux.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéal pour une cuisson douce ou pour un usage cru.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez vos oignons à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Éplucher et hacher, trancher ou couper en dés selon la recette. Utiliser comme base aromatique pour les sauces, soupes, ou comme garniture.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  49. Products
        Product::create([
            'name' => 'Igname 1KG',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">L\'Igname est un tubercule essentiel dans de nombreuses cuisines africaines et au-delà, apprécié pour sa richesse en glucides et sa texture polyvalente. Sélectionnée pour sa qualité supérieure, notre igname est un aliment de base nourrissant et énergétique. Elle peut être bouillie, frite, grillée, ou transformée en purée pour accompagner une variété de sauces et de plats traditionnels. Avec l\'igname RaviT, retrouvez la saveur authentique et les bienfaits nutritionnels d\'un aliment ancestral et réconfortant.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Source d\'Énergie :</b> Riche en glucides complexes.</p></li><li><p data-path-to-node="6,1,0"><b>Polyvalence :</b> Idéale pour bouillir, frire, griller ou faire des purées.</p></li><li><p data-path-to-node="6,2,0"><b>Goût Authentique :</b> Saveur naturelle et texture agréable.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre igname à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Éplucher, laver et préparer selon la recette (bouillie, frite, grillée).</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  50. Products
        Product::create([
            'name' => 'Boîte de Thon',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">La Boîte de Thon&nbsp; est un incontournable de votre garde-manger, offrant une source de protéines saines et savoureuses, toujours à portée de main. Notre thon est sélectionné pour sa qualité et mis en conserve pour préserver sa fraîcheur et ses qualités nutritionnelles. Idéal pour des repas rapides et équilibrés, il agrémente parfaitement vos salades, sandwichs, quiches, pâtes ou gratins. Avec le thon en boîte RaviT, savourez un aliment polyvalent et délicieux qui vous apporte les bienfaits des oméga-3.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Riche en Protéines :</b> Excellent pour une alimentation équilibrée.</p></li><li><p data-path-to-node="6,1,0"><b>Prêt à l\'Emploi :</b> Facile et rapide à incorporer à vos recettes.</p></li><li><p data-path-to-node="6,2,0"><b>Polyvalence :</b> Idéal pour salades, sandwichs, et plats cuisinés.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre thon en boîte à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Égoutter avant utilisation. Peut être consommé froid dans des salades et sandwichs, ou incorporé à des plats chauds.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 


                
        //  51. Products
        Product::create([
            'name' => 'Le Riz Parfumé 1KG',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Le Riz Parfumé 1KG est l\'ingrédient idéal pour apporter un arôme délicat et une saveur exquise à vos repas, même en petite quantité. Issu de grains soigneusement sélectionnés, ce riz se distingue par son parfum naturellement floral et sa texture légère après cuisson. Idéal pour accompagner vos plats asiatiques, vos currys, vos viandes en sauce ou simplement pour être dégusté nature, il apporte une touche d\'élégance et de raffinement à votre table. Le format 1KG est parfait pour les petits foyers ou pour varier les plaisirs.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Arôme Délicat :</b> Parfum naturellement floral et agréable.</p></li><li><p data-path-to-node="6,1,0"><b>Texture Légère :</b> Grains longs et moelleux après cuisson.</p></li><li><p data-path-to-node="6,2,0"><b>Format Pratique :</b> Idéal pour les petites portions et un usage régulier.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre riz parfumé à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> Rincer le riz avant cuisson. Faire cuire dans de l\'eau bouillante salée ou selon la méthode d\'absorption pour préserver son arôme.</p><p data-path-to-node="8"><b>Poids :</b> 1KG</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  52. Products
        Product::create([
            'name' => 'Sachet de Charbon de Bois',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="4">Le Sachet de Charbon de Bois&nbsp; est votre partenaire indispensable pour des grillades réussies et savoureuses. Fabriqué à partir de bois de qualité, ce charbon s\'allume facilement et offre une combustion longue et régulière, garantissant une chaleur optimale pour la cuisson. Idéal pour les barbecues, les grillades de poisson, de viande, ou de légumes, il confère à vos aliments ce goût fumé et authentique tant recherché. Le format sachet est pratique pour le transport et le stockage.</p><p data-path-to-node="5"><b>Avantages RaviT :</b></p><ul data-path-to-node="6"><li><p data-path-to-node="6,0,0"><b>Haute Qualité :</b> Combustion longue et chaleur constante.</p></li><li><p data-path-to-node="6,1,0"><b>Allumage Facile :</b> Pratique pour des grillades rapides.</p></li><li><p data-path-to-node="6,2,0"><b>Goût Fumé Authentique :</b> Idéal pour toutes les grillades.</p></li><li><p data-path-to-node="6,3,0"><b>Accès Facilité :</b> Obtenez votre charbon de bois à crédit via l\'application RaviT.</p></li></ul><p data-path-to-node="7"><b>Utilisation :</b> À utiliser dans un barbecue ou un réchaud adapté. Assurez-vous d\'une ventilation adéquate et respectez les consignes de sécurité.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  53. Products
        Product::create([
            'name' => 'Lait infantile 1er âge',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Description du produit',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  54. Products
        Product::create([
            'name' => 'Quaker',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p>Démarrez vos journées avec vitalité grâce aux Flocons d\'Avoine Quaker "Quick Cooking". Naturels, nutritifs et rapides à préparer, ils sont la base parfaite pour un petit-déjeuner sain et équilibré. Idéaux pour le porridge, les smoothies ou même la pâtisserie.</p><h3>Caractéristiques Clés</h3><p></p><ul data-path-to-node="7"><li><p data-path-to-node="7,0,0"><b>Marque :</b> Quaker (Qualité reconnue mondialement)</p></li><li><p data-path-to-node="7,1,0"><b>Type :</b> Flocons d\'Avoine à cuisson rapide ("Quick Cooking")</p></li><li><p data-path-to-node="7,2,0"><b>Format :</b> Boîte de <b>500g</b> (pour exemple, à adapter si c\'est un autre poids)</p></li><li><p data-path-to-node="7,3,0"><b>Avantages :</b> Riche en fibres, source d\'énergie durable, aide à la digestion, très polyvalent.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  55. Products
        Product::create([
            'name' => 'Bouillon Maggi Cube Poulet',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Sublimez toutes vos préparations culinaires avec le Bouillon Maggi Cube Saveur Poulet. Chaque cube apporte une saveur riche et intense de poulet, relevée d\'épices, pour des plats irrésistibles. L\'ingrédient secret pour des repas savoureux et faciles à réussir.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  56. Products
        Product::create([
            'name' => 'Beurre margarine en sachet',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'La Margarine Avita est votre alliée quotidienne, offrant une saveur agréable et une texture adaptée à toutes vos utilisations. Ce format pratique en sachet est idéal pour le dosage et le stockage. Utilisez-la pour la cuisson, la pâtisserie ou simplement pour accompagner votre pain frais.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  57. Products
        Product::create([
            'name' => 'Pain Gâteau Tranché (500g)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<h3>&nbsp;Moelleux et Frais, pour des Tartines à Crédit !</h3><p></p><p data-path-to-node="7">Ce Pain de Mie est idéal pour le petit-déjeuner, le goûter ou les sandwichs rapides. Tranché, il est prêt à être dégusté nature, grillé, ou accompagné de votre Margarine Avita et de confiture. Sa texture moelleuse et son goût légèrement sucré en font le plaisir de toute la famille.</p>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  58. Products
        Product::create([
            'name' => 'Lait en Poudre Cowbell SACHET',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le Lait en Poudre Cowbell est la solution idéale pour un lait nutritif et crémeux à tout moment. Riche en vitamines et minéraux, il est parfait pour le petit-déjeuner, la préparation de vos thés et cafés, ou pour enrichir vos recettes préférées. Une source de calcium essentielle pour le bien-être de chacun.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  59. Products
        Product::create([
            'name' => 'Lait en Poudre Cowbell (Boîte 900g)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le Lait en Poudre Cowbell en boîte est une solution pratique et économique pour les familles. Riche et onctueux, il est enrichi en vitamines pour offrir une nutrition complète. La boîte assure une meilleure conservation du lait et facilite son dosage.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);               
        //  60. Products
        Product::create([
            'name' => 'Lait Peak en Boîte',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le Lait&nbsp; Peak est l\'ingrédient secret pour des boissons chaudes plus gourmandes, des desserts onctueux et des petits-déjeuners enrichis',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        //  61. Products
        Product::create([
            'name' => 'Lait en Poudre Peak Instantané (Sachet 400g)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Découvrez la richesse et l\'onctuosité du Lait en Poudre Peak, maintenant dans un format sachet pratique. Enrichi en Vitamines A&amp;D, il offre une nutrition essentielle pour toute la famille. Idéal pour vos boissons, vos céréales ou pour donner une touche crémeuse à vos recettes.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  62. Products
        Product::create([
            'name' => 'Lait en Poudre Nido Instantané (Boîte 400g)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le Lait en Poudre Nido de Nestlé est synonyme de qualité et de nutrition. Ce lait entier instantané est enrichi en vitamines et minéraux essentiels, offrant une boisson crémeuse et délicieuse, parfaite pour les enfants comme pour les adultes. Une source d\'énergie et de vitalité pour toutes vos journées.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  63. Products
        Product::create([
            'name' => 'Pâte à Tartiner Nutella (Pot 350g)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le Nutella, c\'est la joie des tartines au petit-déjeuner et au goûter. Sa recette unique à base de noisettes et de cacao offre une expérience gourmande incomparable. Idéal pour les crêpes, les gaufres, ou directement à la cuillère !',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  64. Products
        Product::create([
            'name' => 'Chocolat pot',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Description du produit',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  65. Products
        Product::create([
            'name' => 'Fromage La Vache Qui Rit Original',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'La Vache Qui Rit Original est le fromage fondu préféré des petits et des grands. Crémeux, doux et facile à tartiner, chaque portion individuelle est une source de calcium pour un encas équilibré ou pour accompagner vos repas. Son goût unique et sa texture fondante en font un incontournable du quotidien.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  66. Products
        Product::create([
            'name' => 'Papier Hygiénique Douceur (4 Rouleaux)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Assurez-vous un confort constant pour toute la famille. Notre papier hygiénique combine douceur et résistance. Ce pack de 4 rouleaux est la solution idéale pour éviter de tomber à court. Un produit indispensable à toujours avoir chez soi.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  67. Products
        Product::create([
            'name' => 'Allumettes',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Ne manquez jamais de feu pour votre cuisine ! Les Allumettes "Three Stars" sont des allumettes de sûreté fiables, emballées dans des boîtes solides pour une meilleure protection. Elles sont indispensables pour allumer vos foyers, lampes à pétrole ou bougies.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  68. Products
        Product::create([
            'name' => 'Carton de Spaghettis',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le carton de spaghettis est l\'allié parfait pour nourrir toute la famille avec un plat simple, rapide et délicieux. Que ce soit avec une sauce tomate, à la bolognaise, ou avec une touche d\'huile d\'olive et d\'ail, les spaghettis sont toujours un succès. Un incontournable de votre garde-manger !',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  69. Products
        Product::create([
            'name' => 'Carton de Macaronis Coquillettes',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Le carton de macaronis coquillettes est idéal pour des repas variés et conviviaux. Faciles et rapides à cuisiner, ces petites pâtes se marient parfaitement avec toutes les sauces, en gratin ou en accompagnement. Un essentiel qui plaira à coup sûr à toute la famille !',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        //  70. Products
        Product::create([
            'name' => 'Carton de Nouilles Instantanées (Mix Saveurs)',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="5">Découvrez la commodité du carton de nouilles instantanées, parfait pour des repas rapides, étudiants, ou comme solution de dépannage. Avec un assortiment de saveurs (poulet, bœuf, légumes), vous avez l\'embarras du choix pour varier les plaisirs. Faciles à préparer, elles sont prêtes en quelques minutes !</p><p data-path-to-node="6"></p><h3>&nbsp;Caractéristiques Clés</h3><p></p><ul data-path-to-node="7"><li><p data-path-to-node="7,0,0"><b>Type :</b> Nouilles instantanées (Ramens, Cup Noodles, etc.)</p></li><li><p data-path-to-node="7,2,0"><b>Avantages :</b> Préparation ultra-rapide, idéales pour les petites faims, économiques, grande variété de saveurs.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        //  71. Products
        Product::create([
            'name' => 'Milo',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => 'Milo, la boisson maltée et chocolatée de Nestlé, est la manière délicieuse de commencer la journée avec énergie. Riche en vitamines et minéraux, elle aide à fournir l\'énergie nécessaire pour les activités quotidiennes des enfants et des adultes. À déguster chaude ou froide, pour un boost d\'énergie à tout moment.',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
    
        
        //  72. Products
        Product::create([
            'name' => 'Vinaigre',
            'sale_price' => 00,
            'purchase_price' => 00,
            'description' => '<p data-path-to-node="5">Le Vinaigre Blanc Distillé est un produit miracle pour la maison. Indispensable en cuisine pour assaisonner vos salades ou déglacer vos plats, il est aussi un puissant nettoyant naturel, détartrant, désodorisant et désinfectant. Un seul produit pour mille usages !</p><p data-path-to-node="6"></p><h3>Caractéristiques Clés</h3><p></p><ul data-path-to-node="7"><li><p data-path-to-node="7,0,0"><b>Type :</b> Vinaigre Blanc Distillé (pour la cuisine et l\'entretien)</p></li><li><p data-path-to-node="7,1,0"><b>Format :</b> <b>Bouteille de 1 Litre</b> (Format économique et pratique)</p></li><li><p data-path-to-node="7,2,0"><b>Avantages :</b> Multi-usage (cuisine, nettoyage, désinfection), économique, écologique, sans résidus chimiques.</p></li></ul>',
            'is_perishable' => false,
            'user_id' => 1,
            'categorie_id' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        //  41. Products
        // Product::create([
        //     'name' => 'Piment',
        //     'sale_price' => 00,
        //     'purchase_price' => 00,
        //     'description' => 'description',
        //     'is_perishable' => false,
        //     'user_id' => 1,
        //     'categorie_id' => 1,
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);


    }
}