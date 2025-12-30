<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Order::create([
            'pack_id' => 2,
            'user_id' => 3,
            'fullname' => 'Jean-Marie',
            'email' => 'jeanmarie@gmail.com',
            'is_customized' => false,
            'order_contents' => '["Riz parfumé 5kg", "Poulet 1.5kg", "Tomate 1kg"]', 
            'phone' => '+2290166854796',

            'amount_total' => 26500,
            'amount_paid' => 15500, 

            'payment_status' => 'pending',
            
            'due_date' => $now->copy()->addDays(20),
            'paid_at' => null,
            'token' => Str::random(10),
            
            'other_info' => null,

            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Order::create([
            'pack_id' => 4,
            'user_id' => 4,
            'fullname' => 'Louis',
            'email' => 'louis@gmail.com',
            'is_customized' => false,
            'order_contents' => '["Légumes variés", "Tofu", "Riz complet", "Arachides"]',
            'phone' => '+2290197744500',

            'amount_total' => 33500,
            'amount_paid' => 32000,

            'payment_status' => 'paid',
            
            'due_date' => $now->copy()->addDays(20),
            'paid_at' => $now,
            'token' => Str::random(10),
            
            'other_info' => null,

            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Order::create([
            'pack_id' => 1,
            'user_id' => 3,
            'fullname' => 'Éliote',
            'email' => 'eliote@gmail.com',
            'is_customized' => false,
            'order_contents' => '["Pâtes 2kg", "Œufs 15u", "Sauce tomate", "Oignons"]',
            'phone' => '+2290155741422',

            'amount_total' => 19500,
            'amount_paid' => 10000,

            'payment_status' => 'in_progress',
            
            'due_date' => $now->copy()->subDays(10),
            'paid_at' => null,
            'token' => Str::random(10),
            
            'other_info' => null,

            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        Order::create([
            'pack_id' => 5,
            'user_id' => 4,
            'fullname' => 'Michelle',
            'email' => 'michelle@gmail.com',
            'is_customized' => false,
            'order_contents' => '["Poisson fumé", "Feuilles de manioc", "Gari", "Huile rouge"]',
            'phone' => '+2290166822112',

            'amount_total' => 41500,
            'amount_paid' => 31000,

            'payment_status' => 'in_progress',
            
            'due_date' => $now->copy()->subDays(10),
            'paid_at' => null,
            'token' => Str::random(10),
            
            'other_info' => null,

            'created_at' => $now->copy()->subDays(10),
            'updated_at' => $now,
        ]);
        
        Order::create([
            'pack_id' => 3,
            'user_id' => 3,
            'fullname' => 'Navidad',
            'email' => 'navidad@gmail.com',
            'is_customized' => false,
            'order_contents' => '["Riz", "Poulet", "Légumes", "Fruits", "Lait"]',
            'phone' => '+2290145623874',

            'amount_total' => 31500,
            'amount_paid' => 31500,

            'payment_status' => 'paid',
            
            'due_date' => $now->copy()->addDays(20),
            'paid_at' => $now,
            'token' => Str::random(10),
            
            'other_info' => null,

            'created_at' => $now,
            'updated_at' => $now,
        ]);

    }
}
