<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        Tag::create([
            'name' => 'nutrition',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Tag::create([
            'name' => 'promotion',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Tag::create([
            'name' => 'livraison gratuite',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Tag::create([
            'name' => 'astuces santé',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Tag::create([
            'name' => 'budget étudiant',
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

    }
}
