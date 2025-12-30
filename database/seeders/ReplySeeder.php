<?php

namespace Database\Seeders;

use App\Models\Reply;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ReplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();
        
        Reply::create([
            'content' => 'Merci pour ce retour, nous allons améliorer le service.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 1,
            'comment_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Nous sommes ravis que vous ayez apprécié le pack.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 2,
            'comment_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Votre suggestion a été transmise à l’équipe logistique.',
            'token' => Str::random(10),
            'etat' => false,
            'user_id' => 1,
            'comment_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Nous allons corriger ce problème dès que possible.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 1,
            'comment_id' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Votre fidélité est très appréciée, merci !',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 2,
            'comment_id' => 4,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Avez-vous testé notre nouveau pack vegan ?',
            'token' => Str::random(10),
            'etat' => false,
            'user_id' => 1,
            'comment_id' => 5,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Votre retour nous motive à faire mieux !',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 1,
            'comment_id' => 6,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Merci, nous allons partager cela avec notre équipe qualité.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 2,
            'comment_id' => 7,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Une livraison express est désormais possible sur demande.',
            'token' => Str::random(10),
            'etat' => false,
            'user_id' => 1,
            'comment_id' => 8,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Nous nous excusons pour le désagrément rencontré.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 1,
            'comment_id' => 9,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Oui, ce produit sera de nouveau disponible très bientôt.',
            'token' => Str::random(10),
            'etat' => false,
            'user_id' => 2,
            'comment_id' => 10,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Merci pour votre compréhension, l’équipe vous recontactera.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 1,
            'comment_id' => 11,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'N’hésitez pas à nous faire part de vos prochaines idées.',
            'token' => Str::random(10),
            'etat' => false,
            'user_id' => 1,
            'comment_id' => 12,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Ce point a été traité dans notre dernière mise à jour.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 2,
            'comment_id' => 13,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    
        Reply::create([
            'content' => 'Votre satisfaction est notre priorité, merci de nous l’avoir signalé.',
            'token' => Str::random(10),
            'etat' => true,
            'user_id' => 1,
            'comment_id' => 14,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
