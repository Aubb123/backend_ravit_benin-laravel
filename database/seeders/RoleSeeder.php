<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        // 1. Admin
        // 2. Superviseur
        // 3. Livreur
        // 4. Client
        // 5. Community Management
        // 6. Développeur
        
        Role::create([
            'label' => 'Admin',
            'token' => Str::random(10),
            'description' => 'L’Administrateur est le cœur de la plateforme. Il dispose d’un accès complet à toutes les fonctionnalités : gestion des utilisateurs, des contenus, des transactions et de la configuration système. Son rôle est de superviser le bon fonctionnement général, de prendre des décisions stratégiques et d’intervenir en cas de problème critique. Sans lui, l’écosystème ne tiendrait pas en équilibre.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Role::create([
            'label' => 'Superviseur',
            'token' => Str::random(10),
            'description' => 'Le Superviseur agit comme un contrôleur de terrain. Il surveille les activités opérationnelles quotidiennes, valide les transactions importantes, coordonne les livreurs ou prestataires, et remonte les anomalies aux administrateurs. C’est un rôle clé entre la direction et l’exécution, garantissant rigueur et fluidité.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Role::create([
            'label' => 'Livreur',
            'token' => Str::random(10),
            'description' => 'Le Livreur est responsable de la bonne exécution des livraisons ou prestations physiques liées aux commandes. Il intervient directement auprès des clients, s’assure que les produits ou services sont bien rendus, et informe le système de l’état de chaque mission. Ce rôle demande ponctualité, sérieux et communication efficace.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Role::create([
            'label' => 'Client',
            'token' => Str::random(10),
            'description' => 'Le Client est au centre de la plateforme. C’est pour lui que tout a été conçu : il explore les packs, passe commande, effectue des paiements et interagit avec les autres intervenants. Un bon parcours client est essentiel pour garantir sa fidélité et le bouche-à-oreille. Sa satisfaction alimente l’évolution du système.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Role::create([
            'label' => 'Community Management',
            'token' => Str::random(10),
            'description' => 'Le Community Manager est responsable de l\'animation et de la gestion de la communauté en ligne. Il interagit avec les utilisateurs, répond à leurs questions, modère les discussions et crée du contenu engageant. Son rôle est crucial pour maintenir une atmosphère positive et dynamique au sein de la plateforme.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Role développeur
        Role::create([
            'label' => 'Développeur',
            'token' => Str::random(10),
            'description' => 'Le Développeur est chargé de la conception, du développement et de la maintenance de la plateforme. Il travaille en étroite collaboration avec les autres équipes pour s\'assurer que les fonctionnalités techniques répondent aux besoins des utilisateurs et aux objectifs de l\'entreprise.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
    }
}
