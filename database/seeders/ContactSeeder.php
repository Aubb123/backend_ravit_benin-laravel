<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Contact::create([
            'fullname' => 'Jean Kouassi',
            'email' => 'jean@example.com',
            'phone' => '+22990010001',
            'message' => 'Je souhaite en savoir plus sur les packs disponibles.',
            'objet_id' => 1,
            'user_id' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Awa Traoré',
            'email' => 'awa@example.com',
            'phone' => '+22990010002',
            'message' => 'J’ai un problème avec ma commande récente.',
            'objet_id' => 2,
            'user_id' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Mohamed Diallo',
            'email' => 'mohamed@example.com',
            'phone' => '+22990010003',
            'message' => 'Pouvez-vous me rappeler pour un partenariat ?',
            'objet_id' => 3,
            'user_id' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Fatoumata Koné',
            'email' => 'fatou@example.com',
            'phone' => '+22990010004',
            'message' => 'Le lien de paiement ne fonctionne pas.',
            'objet_id' => 1,
            'user_id' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Alphonse Dossou',
            'email' => 'alphonse@example.com',
            'phone' => '+22990010005',
            'message' => 'Je n’ai pas reçu ma commande.',
            'objet_id' => 2,
            'user_id' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Brigitte Agossou',
            'email' => 'brigitte@example.com',
            'phone' => '+22990010006',
            'message' => 'Merci pour la qualité du service.',
            'objet_id' => 4,
            'user_id' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Koffi Mensah',
            'email' => 'koffi@example.com',
            'phone' => '+22990010007',
            'message' => 'Je souhaite devenir affilié.',
            'objet_id' => 3,
            'user_id' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Salimata Bamba',
            'email' => 'salimata@example.com',
            'phone' => '+22990010008',
            'message' => 'Comment recharger mon solde ?',
            'objet_id' => 1,
            'user_id' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Nestor Hounkpe',
            'email' => 'nestor@example.com',
            'phone' => '+22990010009',
            'message' => 'J’ai une suggestion pour améliorer le service.',
            'objet_id' => 4,
            'user_id' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Chantal Gnahoui',
            'email' => 'chantal@example.com',
            'phone' => '+22990010010',
            'message' => 'Puis-je avoir une facture détaillée ?',
            'objet_id' => 2,
            'user_id' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Jean-Marc Foly',
            'email' => 'jeanmarc@example.com',
            'phone' => '+22990010011',
            'message' => 'Je veux modifier mon adresse de livraison.',
            'objet_id' => 2,
            'user_id' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Sylvie Alladayè',
            'email' => 'sylvie@example.com',
            'phone' => '+22990010012',
            'message' => 'Je suis intéressée par un abonnement mensuel.',
            'objet_id' => 1,
            'user_id' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Serge Gbétoho',
            'email' => 'serge@example.com',
            'phone' => '+22990010013',
            'message' => 'Je veux comprendre comment fonctionne le crédit.',
            'objet_id' => 1,
            'user_id' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Agnès Dénon',
            'email' => 'agnes@example.com',
            'phone' => '+22990010014',
            'message' => 'Merci pour votre aide, tout s’est bien passé.',
            'objet_id' => 4,
            'user_id' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Contact::create([
            'fullname' => 'Moussa Tounkara',
            'email' => 'moussa@example.com',
            'phone' => '+22990010015',
            'message' => 'J’aimerais avoir des informations sur les récompenses affiliées.',
            'objet_id' => 3,
            'user_id' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
