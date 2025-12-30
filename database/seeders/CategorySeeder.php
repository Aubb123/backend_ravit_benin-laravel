<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        // 1. Categories: Recette de cuisine
        Category::create([
            'name' => 'Recette de cuisine',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/01.png',
            'description' => 'Nos articles de blog explorent les bienfaits nutritionnels des céréales, les méthodes de préparation et les recettes traditionnelles. Découvrez également notre sélection de produits céréaliers : riz, maïs, farine, avoine et bien plus.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Categories: Astuces & Conseils
        Category::create([
            'name' => 'Astuces & Conseils',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/02.png',
            'description' => 'Nos conseils d\'experts sur l\'importance des légumineuses dans l\'alimentation, leurs vertus santé et les meilleures façons de les cuisiner. Explorez aussi nos haricots, lentilles, pois chiches et autres légumineuses riches en protéines végétales.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Category::create([
        //     'name' => 'Produits Laitiers',
        //     'token' => Str::random(10),
        //     'path_img' => 'others/all/categories/images/default.png',
        //     'description' => 'Nos articles traitent des bienfaits du calcium, la conservation des produits laitiers et les recettes gourmandes à base de lait. Retrouvez également nos produits laitiers de première qualité : lait frais, fromages artisanaux et yaourts riches en calcium.',
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Category::create([
        //     'name' => 'Fruits & Légumes',
        //     'token' => Str::random(10),
        //     'path_img' => 'others/all/categories/images/default.png',
        //     'description' => 'Nos guides pratiques couvrent la nutrition, les saisons de récolte et les astuces de conservation des fruits et légumes. Cette catégorie propose aussi nos meilleurs produits du terroir : fruits et légumes frais de saison, sources naturelles de vitamines.',
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Category::create([
        //     'name' => 'Produits Carnés',
        //     'token' => Str::random(10),
        //     'path_img' => 'others/all/categories/images/default.png',
        //     'description' => 'Nos conseils culinaires portent sur les techniques de cuisson, la sélection des morceaux et l\'équilibre nutritionnel des protéines animales. Découvrez aussi nos produits carnés premium : viandes fraîches, poissons et volailles sélectionnés pour leur qualité.',
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Category::create([
        //     'name' => 'Épices & Condiments',
        //     'token' => Str::random(10),
        //     'path_img' => 'others/all/categories/images/default.png',
        //     'description' => 'Nos articles explorent l\'art de l\'assaisonnement, les mélanges d\'épices et les traditions culinaires du monde. Explorez également notre gamme d\'épices authentiques, condiments traditionnels et assaisonnements pour sublimer vos plats.',
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // Category::create([
        //     'name' => 'Boissons & Infusions',
        //     'token' => Str::random(10),
        //     'path_img' => 'others/all/categories/images/default.png',
        //     'description' => 'Nos conseils portent sur l\'hydratation, les vertus des plantes et la préparation des boissons traditionnelles. Cette section regroupe aussi nos boissons artisanales : boissons naturelles, jus de fruits frais, thés et infusions pour tous les goûts.',
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // 3. Categories: Nutrition & Bien-être
        Category::create([
            'name' => 'Nutrition & Bien-être',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/03.png',
            'description' => 'Nos articles d\'experts traitent de l\'équilibre alimentaire, les régimes spécifiques et les conseils nutritionnels personnalisés. Découvrez aussi nos produits santé : compléments alimentaires, superaliments et produits dédiés au bien-être nutritionnel.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

        // 4. Categories: Féculents
        Category::create([
            'name' => 'Féculent',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/04.jpg',
            'description' => '<span data-huuid="6836184125635283459" style="color: rgb(0, 29, 53); font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 16px;">Les féculents sont des aliments d\'origine végétale riches en amidon, une forme de glucide complexe qui fournit au corps de l\'énergie de manière progressive.&nbsp;</span><span data-huuid="6836184125635281454" style="color: rgb(0, 29, 53); font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 16px;">Ils se distinguent des glucides simples des aliments sucrés par cette libération lente d\'énergie.&nbsp;</span><span data-huuid="6836184125635283545" style="color: rgb(0, 29, 53); font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 16px;">Les exemples courants incluent les céréales (pain, pâtes, riz), les légumes secs (lentilles, haricots) et les tubercules comme les pommes de terre.<span jscontroller="JHnpme" class="pjBG2e" data-cid="25518351-6b39-45de-b7b4-0a01fa0445e7" jsaction="rcuQ6b:npT2md"><span class="UV3uM" style="text-wrap-mode: nowrap;">&nbsp;</span></span></span>',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5. Categories: Pâtes Alimentaires
        Category::create([
            'name' => 'Pâtes Alimentaires',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/05.jpg',
            'description' => '<div class="LT6XE" style="display: flow-root; overflow-y: clip; position: relative; overflow-wrap: break-word; max-width: 100%; min-width: 0px; flex: 1 1 0%; font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 16px;"><div jsname="dvXlsc" class="f5cPye" data-rl="fr" data-lht="983" style=""><div class="WaaZC" style=""><div class="RJPOee EIJn2" style="animation: auto ease 0s 1 normal none running none !important;"><div class="rPeykc" data-hveid="CAIQAQ" data-ved="2ahUKEwi5kcKb4M6PAxVEWUEAHYyxOTMQo_EKegQIAhAB" style="margin: 0px 0px 10px;"><p>La catégorie <strong>pâtes alimentaires</strong> regroupe tous les produits fabriqués à base de semoule de blé dur, farine de blé tendre, ou parfois d’autres farines (maïs, riz, pois chiche, lentilles, etc.). C’est une catégorie très vaste, et pour la structurer clairement (par exemple dans ton projet RaviT ou un catalogue e-commerce), on peut la découper comme suit :</p>
                <h3>1. <strong>Par type de forme</strong></h3>
                <ul>
                <li>
                <p><strong>Longues</strong> : spaghetti, linguine, tagliatelle, fettucine, capellini…</p>
                </li>
                <li>
                <p><strong>Courtes</strong> : penne, fusilli, farfalle, rigatoni, macaroni…</p>
                </li>
                <li>
                <p><strong>Petites</strong> (souvent pour soupe) : vermicelles, alphabets, orzo, coquillettes…</p>
                </li>
                <li>
                <p><strong>Spéciales / fraîches</strong> : lasagnes, ravioli, tortellini, gnocchi (même si techniquement c’est pomme de terre), cannelloni.</p>
                </li>
                </ul>
                <h3>2. <strong>Par ingrédient de base</strong></h3>
                <ul>
                <li>
                <p><strong>Classiques</strong> : blé dur / blé tendre.</p>
                </li>
                <li>
                <p><strong>Sans gluten</strong> : riz, maïs, quinoa.</p>
                </li>
                <li>
                <p><strong>Riches en protéines</strong> : pois chiche, lentilles, pois cassés.</p>
                </li>
                <li>
                <p><strong>Biologiques</strong> : issues de cultures sans pesticides.</p>
                </li>
                </ul>
                <h3>3. <strong>Par préparation</strong></h3>
                <ul>
                <li>
                <p><strong>Pâtes sèches</strong> : les plus courantes, longue conservation.</p>
                </li>
                <li>
                <p><strong>Pâtes fraîches</strong> : se trouvent au rayon frais, durée de vie courte.</p>
                </li>
                <li>
                <p><strong>Précuites / instantanées</strong> : nouilles rapides, cup noodles.</p>
                </li>
                </ul>
                <h3>4. <strong>Par usage culinaire</strong></h3>
                <ul>
                <li>
                <p><strong>Cuisine rapide / familiale</strong> : spaghetti, penne, macaroni.</p>
                </li>
                <li>
                <p><strong>Cuisine gastronomique</strong> : tagliatelle fraîches, ravioli, pappardelle.</p>
                </li>
                <li>
                <p><strong>Soupes / potages</strong> : vermicelles, alphabet, étoiles.</p>
                </li>
                <li>
                <p><strong>Street food / snacking</strong> : nouilles instantanées, yakisoba, ramen.</p>
                </li>
                </ul>
                <h3>5. <strong>Par origine / style culinaire</strong></h3>
                <ul>
                <li>
                <p><strong>Italiennes</strong> : spaghetti, rigatoni, lasagnes.</p>
                </li>
                <li>
                <p><strong>Asiatiques</strong> : ramen, soba (sarrasin), udon, nouilles de riz, vermicelles transparents.</p>
                </li>
                <li>
                <p><strong>Africaines locales</strong> (souvent en adaptation) : pâtes sèches classiques, utilisées dans le “spaghetti africain” ou plats de rue.</p></li></ul></div></div></div></div></div>',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6. Categories: Sucre
        Category::create([
            'name' => 'Sucre',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/06.jpg',
            'description' => '<p data-start="208" data-end="548">Le sucre est un produit alimentaire de base, utilisé pour sucrer, conserver et préparer de nombreuses recettes. Il provient principalement de la betterave sucrière et de la canne à sucre. Polyvalent, il se décline en plusieurs formes adaptées aux usages quotidiens (boissons, pâtisserie, confiserie, cuisine).</p>
                <p data-start="550" data-end="585"><strong data-start="550" data-end="583">Principales sous-catégories :</strong></p>
                <ol data-start="586" data-end="1267">
                <li data-start="586" data-end="713">
                <p data-start="589" data-end="620"><strong data-start="589" data-end="618">Sucre en poudre / semoule</strong></p>
                <ul data-start="624" data-end="713">
                <li data-start="624" data-end="655">
                <p data-start="626" data-end="655">Fin, se dissout facilement.</p>
                </li>
                <li data-start="659" data-end="713">
                <p data-start="661" data-end="713">Usage : pâtisserie, confitures, boissons, cuisine.</p>
                </li>
                </ul>
                </li>
                <li data-start="715" data-end="833">
                <p data-start="718" data-end="741"><strong data-start="718" data-end="739">Sucre en morceaux</strong></p>
                <ul data-start="745" data-end="833">
                <li data-start="745" data-end="796">
                <p data-start="747" data-end="796">Blocs de sucre compressé, pratiques pour doser.</p>
                </li>
                <li data-start="800" data-end="833">
                <p data-start="802" data-end="833">Usage : café, thé, infusions.</p>
                </li>
                </ul>
                </li>
                <li data-start="835" data-end="975">
                <p data-start="838" data-end="855"><strong data-start="838" data-end="853">Sucre glace</strong></p>
                <ul data-start="859" data-end="975">
                <li data-start="859" data-end="927">
                <p data-start="861" data-end="927">Extra-fin, souvent additionné d’amidon pour éviter les grumeaux.</p>
                </li>
                <li data-start="931" data-end="975">
                <p data-start="933" data-end="975">Usage : pâtisserie, glaçage, décoration.</p>
                </li>
                </ul>
                </li>
                <li data-start="977" data-end="1114">
                <p data-start="980" data-end="1017"><strong data-start="980" data-end="1015">Sucre roux de canne / cassonade</strong></p>
                <ul data-start="1021" data-end="1114">
                <li data-start="1021" data-end="1056">
                <p data-start="1023" data-end="1056">Plus parfumé, notes de caramel.</p>
                </li>
                <li data-start="1060" data-end="1114">
                <p data-start="1062" data-end="1114">Usage : pâtisserie, cocktails, desserts exotiques.</p>
                </li>
                </ul>
                </li>
                <li data-start="1116" data-end="1267">
                <p data-start="1119" data-end="1140"><strong data-start="1119" data-end="1138">Sucres spéciaux</strong></p>
                <ul data-start="1144" data-end="1267">
                <li data-start="1144" data-end="1198">
                <p data-start="1146" data-end="1198">Vergeoise, perlé, sucre bio, édulcorants naturels.</p>
                </li>
                <li data-start="1202" data-end="1267">
                <p data-start="1204" data-end="1267">Usage : recettes traditionnelles, viennoiseries, décorations.</p>
                </li>
                </ul>
                </li>
                </ol>
                <p data-start="1269" data-end="1296"><strong data-start="1269" data-end="1294">Formats disponibles :</strong></p>
                <ul data-start="1297" data-end="1466">
                <li data-start="1297" data-end="1351">
                <p data-start="1299" data-end="1351">Sachets de 500 g à 1 kg (poudre, glace, cassonade)</p>
                </li>
                <li data-start="1352" data-end="1398">
                <p data-start="1354" data-end="1398">Boîtes ou étuis de 750 g à 1 kg (morceaux)</p>
                </li>
                <li data-start="1399" data-end="1466">
                <p data-start="1401" data-end="1466">Sucres spéciaux en conditionnements plus petits (250 g à 500 g)</p>
                </li>
                </ul>
                <p data-start="1468" data-end="1503"><strong data-start="1468" data-end="1501">Atouts pour le consommateur :</strong></p>
                <ul data-start="1504" data-end="1650">
                <li data-start="1504" data-end="1543">
                <p data-start="1506" data-end="1543">Produit universel et indispensable.</p>
                </li>
                <li data-start="1544" data-end="1598">
                <p data-start="1546" data-end="1598">Différentes textures et saveurs selon les besoins.</p>
                </li>
                <li data-start="1599" data-end="1650">
                <p data-start="1601" data-end="1650">Versions classiques et biologiques disponibles.</p></li></ul>',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 7. Categories: Sauce
        Category::create([
            'name' => 'Sauce',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/07.jpg',
            'description' => '<p data-start="285" data-end="597">Les sauces sont des préparations culinaires liquides, crémeuses ou semi figées, destinées à accompagner, assaisonner ou relever les plats. Elles jouent un rôle central dans la cuisine du monde entier, allant de la simple sauce tomate aux préparations gastronomiques plus complexes.</p>',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 8. Categories: Biscuits / Cookies
        Category::create([
            'name' => 'Biscuits / Cookies',
            'token' => Str::random(10),
            'path_img' => 'others/all/categories/images/08.jpg',
            'description' => '<p data-start="258" data-end="674">Les biscuits et cookies regroupent un large éventail de produits de boulangerie secs, sucrés ou salés, généralement prêts à consommer. Ils peuvent être consommés seuls, en encas, au petit-déjeuner, ou en accompagnement de boissons chaudes et froides. La catégorie inclut aussi bien les biscuits traditionnels que les déclinaisons modernes enrichies en fibres, protéines ou sans gluten.</p>
                <hr data-start="676" data-end="679">
                <p data-start="681" data-end="714"><strong data-start="681" data-end="714">Sous-catégories principales :</strong></p>
                <ol data-start="716" data-end="1543">
                <li data-start="716" data-end="848">
                <p data-start="719" data-end="752"><strong data-start="719" data-end="750">Biscuits secs traditionnels</strong></p>
                <ul data-start="756" data-end="848">
                <li data-start="756" data-end="793">
                <p data-start="758" data-end="793">Petits beurres, sablés, galettes.</p>
                </li>
                <li data-start="797" data-end="848">
                <p data-start="799" data-end="848">Usage : encas, goûter, accompagnement café/thé.</p>
                </li>
                </ul>
                </li>
                <li data-start="850" data-end="994">
                <p data-start="853" data-end="866"><strong data-start="853" data-end="864">Cookies</strong></p>
                <ul data-start="870" data-end="994">
                <li data-start="870" data-end="938">
                <p data-start="872" data-end="938">Classiques (aux pépites de chocolat, aux noix, aux fruits secs).</p>
                </li>
                <li data-start="942" data-end="994">
                <p data-start="944" data-end="994">Versions moelleuses, croustillantes ou fourrées.</p>
                </li>
                </ul>
                </li>
                <li data-start="996" data-end="1130">
                <p data-start="999" data-end="1021"><strong data-start="999" data-end="1019">Biscuits fourrés</strong></p>
                <ul data-start="1025" data-end="1130">
                <li data-start="1025" data-end="1072">
                <p data-start="1027" data-end="1072">Crème (vanille, chocolat, fraise, caramel).</p>
                </li>
                <li data-start="1076" data-end="1130">
                <p data-start="1078" data-end="1130">Marques emblématiques (ex. type Oreo, Prince, BN).</p>
                </li>
                </ul>
                </li>
                <li data-start="1132" data-end="1280">
                <p data-start="1135" data-end="1179"><strong data-start="1135" data-end="1177">Biscuits petit-déjeuner / énergétiques</strong></p>
                <ul data-start="1183" data-end="1280">
                <li data-start="1183" data-end="1234">
                <p data-start="1185" data-end="1234">Riche en fibres, vitamines, céréales complètes.</p>
                </li>
                <li data-start="1238" data-end="1280">
                <p data-start="1240" data-end="1280">Souvent vendus en sachets individuels.</p>
                </li>
                </ul>
                </li>
                <li data-start="1282" data-end="1413">
                <p data-start="1285" data-end="1315"><strong data-start="1285" data-end="1313">Biscuits apéritifs salés</strong></p>
                <ul data-start="1319" data-end="1413">
                <li data-start="1319" data-end="1365">
                <p data-start="1321" data-end="1365">Crackers, sticks salés, biscuits soufflés.</p>
                </li>
                <li data-start="1369" data-end="1413">
                <p data-start="1371" data-end="1413">Saveurs : fromage, herbes, paprika, etc.</p>
                </li>
                </ul>
                </li>
                <li data-start="1415" data-end="1543">
                <p data-start="1418" data-end="1452"><strong data-start="1418" data-end="1450">Biscuits santé / diététiques</strong></p>
                <ul data-start="1456" data-end="1543">
                <li data-start="1456" data-end="1492">
                <p data-start="1458" data-end="1492">Sans sucre ajouté, allégés, bio.</p>
                </li>
                <li data-start="1496" data-end="1543">
                <p data-start="1498" data-end="1543">Sans gluten, riches en fibres ou protéines.</p>
                </li>
                </ul>
                </li>
                </ol>
                <hr data-start="1545" data-end="1548">
                <p data-start="1550" data-end="1577"><strong data-start="1550" data-end="1575">Formats disponibles :</strong></p>
                <ul data-start="1578" data-end="1752">
                <li data-start="1578" data-end="1619">
                <p data-start="1580" data-end="1619"><strong data-start="1580" data-end="1601">Paquets familiaux</strong> (200 g à 1 kg).</p>
                </li>
                <li data-start="1620" data-end="1681">
                <p data-start="1622" data-end="1681"><strong data-start="1622" data-end="1645">Sachets individuels</strong> (idéal pour goûter ou lunch box).</p>
                </li>
                <li data-start="1682" data-end="1752">
                <p data-start="1684" data-end="1752"><strong data-start="1684" data-end="1724">Boîtes métalliques ou carton premium</strong> (cadeaux, biscuits fins).</p>
                </li>
                </ul>
                <hr data-start="1754" data-end="1757">
                <p data-start="1759" data-end="1789"><strong data-start="1759" data-end="1787">Atouts de la catégorie :</strong></p>
                <ul data-start="1790" data-end="1985">
                <li data-start="1790" data-end="1845">
                <p data-start="1792" data-end="1845">Snack universel apprécié de toutes les générations.</p>
                </li>
                <li data-start="1846" data-end="1911">
                <p data-start="1848" data-end="1911">Large choix entre produits économiques, gourmands et premium.</p>
                </li>
                <li data-start="1912" data-end="1985">
                <p data-start="1914" data-end="1985">Adapté à toutes occasions : goûter, apéritif, petit-déjeuner, voyage.</p></li></ul>',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

    }
}
