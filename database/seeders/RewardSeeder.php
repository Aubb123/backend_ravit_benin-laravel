<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RewardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Reward::create([
            'label' => 'Samsung Galaxy Z Fold',
            'condition' => 100000,
            'description' => 'Lorsque le total des commandes atteindra 100.000 FCFA, l’utilisateur recevra un téléphone Android basique pour récompenser sa fidélité au service.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'PC HP Core i7',
            'condition' => 500000,
            'description' => 'Une fois qu’un utilisateur a accumulé 500.000 FCFA d’achats sur la plateforme, il devient éligible pour recevoir un ordinateur portable pour améliorer son quotidien.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'Télévision LED 32"',
            'condition' => 300000,
            'description' => 'Dès que le total cumulé des commandes atteint 300.000 FCFA, l’utilisateur pourra recevoir une télévision LED 32" pour profiter de ses moments de détente.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'Moto HAOJUE 115 neuve',
            'condition' => 1000000,
            'description' => 'Un client atteignant 1.000.000 FCFA d’achats cumulatifs se verra attribuer une moto neuve comme récompense majeure de fidélité.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'Machine à laver ROCH',
            'condition' => 600000,
            'description' => 'Lorsque le seuil de 600.000 FCFA d’achats est franchi, l’utilisateur peut réclamer une machine à laver moderne pour faciliter ses tâches ménagères.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'Réfrigérateur 2 portes',
            'condition' => 700000,
            'description' => 'Avec un cumul d’achats de 700.000 FCFA, l’utilisateur a droit à un réfrigérateur deux portes, pratique pour mieux conserver ses produits alimentaires.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'Casque audio Bluetooth',
            'condition' => 150000,
            'description' => 'À partir de 150.000 FCFA d’achats, un casque audio Bluetooth est offert pour encourager l’utilisateur à continuer de consommer régulièrement.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Reward::create([
            'label' => 'Carte cadeau de 50.000 FCFA',
            'condition' => 250000,
            'description' => 'Dès qu’un utilisateur atteint 250.000 FCFA de dépenses sur la plateforme, il reçoit une carte cadeau d’une valeur de 50.000 FCFA à utiliser librement.',
            'etat' => true,
            'user_id' => 1,
            'path_img' => 'others/all/rewards/images/default.jpg',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

    }
}
