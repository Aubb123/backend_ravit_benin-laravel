<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\DeliveryConfirmation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DeliveryConfirmationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        DeliveryConfirmation::create([
            'deliverie_id' => 1,
            'verification' => 0,
            'code_order' => 'd4e5r8t36q',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
