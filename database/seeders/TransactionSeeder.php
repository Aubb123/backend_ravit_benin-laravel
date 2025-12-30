<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 1, // Caution
            'order_id' => 1,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 1000,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
 
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 2, // Solde principal
            'order_id' => 1,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 550,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 3, // MTN Momo
            'order_id' => 2,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 3200,
            'transaction_number' => '+229 0198254136',
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 2, // Solde principale
            'order_id' => 3,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 1000,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 2, // Solde principale
            'order_id' => 4,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 1600,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 1, // Caution
            'order_id' => 4,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 1500,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 1, // Caution
            'order_id' => 5,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 500,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v


        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 3, // MTN MoMo
            'order_id' => 5,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 800,
            'transaction_number' => '+229 0145123225',
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 2, // MTN momo
            'order_id' => 5,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 200,
            'transaction_number' => '+229 0199784552',
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // v
        Transaction::create([
            'user_id' => rand(3, 5),
            'payment_method_id' => 2, // Solde Principale
            'order_id' => 5,
            
            'transaction_id' => null,
            'transaction_status' => null,
            
            'amount' => 1500,
            'transaction_number' => null,
            'etat' => true,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
