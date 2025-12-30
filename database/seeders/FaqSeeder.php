<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        $faqs = [
            [
                'title' => 'Comment fonctionne la commande à crédit ?',
                'description' => 'La commande à crédit vous permet d\'acheter des produits maintenant et de payer plus tard. Vous devez d\'abord constituer une caution équivalente à 30% du montant total. Une fois votre caution validée, vous pouvez commander et disposer de 30 jours pour régler le solde restant via Mobile Money ou virement bancaire.'
            ],
            [
                'title' => 'Quel est le rôle de la caution ?',
                'description' => 'La caution est un dépôt de garantie qui sécurise votre commande à crédit. Elle représente 30% du montant total de votre commande et reste bloquée jusqu\'au paiement complet. En cas de non-paiement dans les délais, la caution est utilisée pour couvrir une partie des frais, et vous devrez la reconstituer pour futures commandes.'
            ],
            [
                'title' => 'Comment recharger mon solde via Mobile Money ?',
                'description' => 'Pour recharger votre solde, rendez-vous dans votre tableau de bord, section "Portefeuille". Choisissez "Mobile Money", sélectionnez votre opérateur (MTN, Moov, etc.), saisissez le montant et votre numéro. Vous recevrez un code USSD à composer. La recharge est effective immédiatement après confirmation.'
            ],
            [
                'title' => 'Puis-je modifier ma commande après validation ?',
                'description' => 'Une fois votre commande validée et payée, les modifications ne sont plus possibles. Cependant, dans les 2 heures suivant la validation, vous pouvez nous contacter via le chat en ligne ou par téléphone pour demander une modification exceptionnelle. Après expédition, aucune modification n\'est possible.'
            ],
            [
                'title' => 'Comment suivre mes livraisons ?',
                'description' => 'Vous recevez un code de suivi par SMS et email après expédition. Connectez-vous à votre compte, section "Mes commandes" pour voir le statut en temps réel. Vous pouvez également suivre votre colis via notre chatbot ou en appelant notre service client. Les notifications automatiques vous informent à chaque étape.'
            ],
            [
                'title' => 'Est-ce que je peux parrainer mes amis ?',
                'description' => 'Oui ! Notre programme de parrainage vous permet d\'inviter vos amis et de gagner des récompenses. Partagez votre code de parrainage unique depuis votre tableau de bord. Quand votre filleul effectue sa première commande de plus de 10 000 FCFA, vous recevez tous les deux un bonus de 2 000 FCFA.'
            ],
            [
                'title' => 'Comment gagner des récompenses via l\'affiliation ?',
                'description' => 'Devenez affilié en postulant dans votre espace personnel. Une fois approuvé, vous recevez des liens personnalisés à partager. Vous gagnez 5% sur chaque vente générée, payés mensuellement. Plus vous vendez, plus votre commission augmente : jusqu\'à 10% pour les super-affiliés avec plus de 50 ventes/mois.'
            ],
            [
                'title' => 'Combien de temps pour remplacer une caution utilisée ?',
                'description' => 'Si votre caution est utilisée suite à un non-paiement, vous devez la reconstituer avant de pouvoir commander à nouveau à crédit. Le délai dépend de votre historique : immédiat pour les bons clients, 7 jours pour les premiers incidents, 30 jours en cas de récidive. Vous recevez une notification avec les détails.'
            ],
            [
                'title' => 'Quelles sont les conditions pour commander un pack ?',
                'description' => 'Pour commander un pack, vous devez avoir un compte vérifié avec numéro de téléphone et email confirmés. Certains packs premium nécessitent un historique de commandes positif. Le paiement peut se faire comptant ou à crédit (avec caution). Les packs sont soumis à disponibilité et peuvent avoir des restrictions géographiques.'
            ],
            [
                'title' => 'Puis-je commander plusieurs packs à la fois ?',
                'description' => 'Oui, vous pouvez commander plusieurs packs simultanément. Cependant, votre limite de crédit globale s\'applique à l\'ensemble de vos commandes en cours. Pour les commandes importantes, nous recommandons de nous contacter pour négocier des conditions spéciales et optimiser les frais de livraison.'
            ],
            [
                'title' => 'Quels sont les moyens de paiement disponibles ?',
                'description' => 'Nous acceptons plusieurs moyens de paiement : Mobile Money (MTN, Moov, Orange), virements bancaires, espèces à la livraison (selon zones), cartes bancaires via notre plateforme sécurisée. Pour les commandes à crédit, seuls Mobile Money et virements sont acceptés pour le solde restant.'
            ],
            [
                'title' => 'Comment recevoir des notifications importantes ?',
                'description' => 'Activez les notifications dans votre profil pour recevoir des alertes par SMS et email concernant : confirmations de commande, statuts de livraison, rappels de paiement, offres spéciales. Vous pouvez personnaliser vos préférences et choisir les types de notifications qui vous intéressent.'
            ],
            [
                'title' => 'Mes données sont-elles sécurisées ?',
                'description' => 'Nous utilisons un cryptage SSL 256 bits pour protéger vos données. Vos informations bancaires ne sont pas stockées sur nos serveurs mais traitées par des partenaires certifiés PCI DSS. Nous respectons la réglementation RGPD et ne partageons jamais vos données personnelles avec des tiers sans votre consentement.'
            ],
            [
                'title' => 'Comment accéder à mon tableau de bord ?',
                'description' => 'Connectez-vous sur notre site avec votre email et mot de passe. Votre tableau de bord affiche : solde du portefeuille, commandes en cours, historique des achats, programme de fidélité, paramètres du compte. Vous pouvez aussi y gérer vos informations personnelles et préférences de livraison.'
            ],
            [
                'title' => 'Que se passe-t-il en cas de non-paiement ?',
                'description' => 'En cas de non-paiement dans les 30 jours, votre caution est utilisée pour couvrir partiellement la dette. Vous recevez des rappels par SMS et email avant échéance. Après utilisation de la caution, votre compte est suspendu pour nouvelles commandes à crédit jusqu\'à régularisation complète et reconstitution de la caution.'
            ]
        ];
    
        foreach ($faqs as $faq) {
            Faq::create([
                'title' => $faq['title'],
                'token' => Str::random(10),
                'description' => $faq['description'],
                'user_id' => 1, // Remplacer par un ID existant dans la table users
                'etat' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}