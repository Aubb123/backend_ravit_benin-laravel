<?php

namespace Database\Seeders;

use App\Models\Claim;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ClaimSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Claim::create([
            'user_id' => 5,
            'reward_id' => 1,
            'status' => 'sent',
            'answerBureau' => null,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
