<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\OrderDeliverie;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OrderDeliverieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        OrderDeliverie::create([
            'numero' => 1,
            'order_id' => 1,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(3),
            'second_delivery_date' => Carbon::today()->addDays(5),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)), 
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 2,
            'order_id' => 1,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(15),
            'second_delivery_date' => Carbon::today()->addDays(17),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 1,
            'order_id' => 2,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(3),
            'second_delivery_date' => Carbon::today()->addDays(5),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 2,
            'order_id' => 2,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(15),
            'second_delivery_date' => Carbon::today()->addDays(17),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 1,
            'order_id' => 3,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(3),
            'second_delivery_date' => Carbon::today()->addDays(5),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 2,
            'order_id' => 3,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(15),
            'second_delivery_date' => Carbon::today()->addDays(17),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 1,
            'order_id' => 4,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(3),
            'second_delivery_date' => Carbon::today()->addDays(5),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 2,
            'order_id' => 4,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(15),
            'second_delivery_date' => Carbon::today()->addDays(17),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 1,
            'order_id' => 5,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(3),
            'second_delivery_date' => Carbon::today()->addDays(5),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        OrderDeliverie::create([
            'numero' => 2,
            'order_id' => 5,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,
            
            'first_delivery_date' => Carbon::today()->addDays(15),
            'second_delivery_date' => Carbon::today()->addDays(17),
            'delivery_date' => null,
            'delivery_type' => 'home',
            'delivery_address' => 'Cotonou, Bénin',
            'delivery_amount' => 1500,
                
            'code' => strtoupper(Str::random(10)),
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
