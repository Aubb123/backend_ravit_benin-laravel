<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();
        
        $comments = [
            'Très bon article, merci pour le partage.',
            'J’ai testé ce pack, très satisfait.',
            'Des infos utiles pour les étudiants.',
            'Vivement la prochaine livraison gratuite !',
            'Ce produit est de qualité exceptionnelle.',
            'J’ai une question sur la validité du crédit.',
            'Merci pour ces conseils santé !',
            'Super initiative, RaviT !',
            'Je recommande à 100%.',
            'Les prix sont très abordables.',
            'La livraison était rapide et efficace.',
            'Un blog très bien écrit.',
            'Bravo à l’équipe derrière ce service.',
            'Je veux en savoir plus sur le programme d’affiliation.',
            'Excellent service client, rien à dire.',
        ];
    
        foreach ($comments as $i => $content) {
            Comment::create([
                'content' => $content,
                'commentable_id' => rand(1, 5),
                // 'commentable_type' => $i % 2 === 0 ? 'App\\Models\\PackItem' : 'App\\Models\\Blog',
                'commentable_type' => 'App\\Models\\Blog',
                'token' => Str::random(10),
                'etat' => $i % 3 === 0,
                'user_id' => rand(1, 4),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
