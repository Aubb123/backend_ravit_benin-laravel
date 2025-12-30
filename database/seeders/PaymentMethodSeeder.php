<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        PaymentMethod::create([
            'name' => 'Caution',
            'description' => "La caution est un montant déposé à l’avance comme garantie. Il est bloqué temporairement et ne peut être utilisé que dans certaines conditions précises. Ce montant peut être restitué totalement ou partiellement ",
            'is_active' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        PaymentMethod::create([
            'name' => 'Compte principal',
            'description' => 'Le compte principal représente le solde principal de l’utilisateur sur la plateforme. C’est le montant dont il dispose librement pour effectuer des paiements, des transferts ou d\'autres opérations courantes.',
            'is_active' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
                
        PaymentMethod::create([
            'name' => 'MTN Mobile Money',
            'description' => 'MTN Mobile Money est un moyen de paiement mobile lié à un numéro de téléphone. Il permet à l’utilisateur d’envoyer, recevoir de l’argent ou effectuer des paiements via le service mobile de l’opérateur MTN.',
            'is_active' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        PaymentMethod::create([
            'name' => 'Fedapay',
            'description' => 'FedaPay aide les petites et grandes entreprises à recevoir des paiements afin de maximiser leurs opportunités de vente. Les entreprises peuvent désormais utiliser un seul moyen de paiement et accepter le Mobile Money et les cartes de crédit.',
            'is_active' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

    }
}
