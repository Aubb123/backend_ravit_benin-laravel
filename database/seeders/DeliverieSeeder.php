<?php

namespace Database\Seeders;

use App\Models\Deliverie;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DeliverieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Deliverie::create([
            'user_id' => 5,
            'order_deliverie_id' => 2, 
            'status' => 'pending',
            'started_at' => null,
            'delivered_at' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
