<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        User::create([
            'token' => Str::random(10),
            'fullname' => 'Ravit',
            'email' => 'ravit.benin@gmail.com',
            'password' => Hash::make('password'),
            'sexe' => 'homme',
            'etat' => true,
            'path_img' => 'others/all/users/images/01.jpg',
            // ...            
            'phone' => '+2290157300300',
            'balance' => 0,
            'caution_balance' => 0,
            'reward_points' => 0,
            'referral_code' => Str::random(10),
            'user_id' => null,            
            // ...
            'role_id' => 1, // Admin
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        User::create([
            'token' => Str::random(10),
            'fullname' => 'TOKPO Fabrice',
            'email' => 'tokpofabrice@gmail.com',
            'password' => Hash::make('password'),
            'sexe' => 'homme',
            'etat' => true,
            'path_img' => 'others/all/users/images/02.png',
            // ...            
            'phone' => '+2290196500669',
            'balance' => 0,
            'caution_balance' => 0,
            'reward_points' => 0,
            'referral_code' => Str::random(10),
            'user_id' => 1, // Ravit          
            // ...
            'role_id' => 1, // Admin
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        User::create([
            'token' => Str::random(10),
            'fullname' => 'Peace Delali DORL',
            'email' => 'dorledzidlalipeace@gmail.com',
            'password' => Hash::make('password'),
            'sexe' => 'femme',
            'etat' => true,
            'path_img' => 'others/all/users/images/03.jpg',
            // ...            
            'phone' => '+2290196365470',
            'balance' => 0,
            'caution_balance' => 0,
            'reward_points' => 0,
            'referral_code' => Str::random(10),
            'user_id' => null,            
            // ...
            'role_id' => 1, // Admin
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        User::create([
            'token' => Str::random(10),
            'fullname' => 'KOTO Aubanel',
            'email' => 'aubanelk@gmail.com',
            'password' => Hash::make('password'),
            'sexe' => 'homme',
            'etat' => true,
            'path_img' => 'others/all/users/images/default.jpg', 
            // ...            
            'phone' => '+2290157300300',
            'balance' => 0,
            'caution_balance' => 0,
            'reward_points' => 0,
            'referral_code' => null,
            'user_id' => null, // Ravit          
            // ...
            'role_id' => 6, // Développeur
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // User::create([
        //     'token' => Str::random(10),
        //     'fullname' => 'Hénock',
        //     'email' => 'pegrand29@gmail.com',
        //     'password' => Hash::make('password'),
        //     'sexe' => 'homme',
        //     'etat' => true,
        //     // ...            
        //     'phone' => '+2290199857441',
        //     'balance' => 0,
        //     'caution_balance' => 0,
        //     'reward_points' => 0,
        //     'user_id' => null,            
        //     // ...
        //     'role_id' => 2,
        //     'remember_token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // User::create([
        //     'token' => Str::random(10),
        //     'fullname' => 'Madjid',
        //     'email' => 'kotoaubanel2@gmail.com',
        //     'password' => Hash::make('password'),
        //     'sexe' => 'homme',
        //     'etat' => true,
        //     // ...            
        //     'phone' => '+2290164522584',
        //     'balance' => 0,
        //     'caution_balance' => 0,
        //     'reward_points' => 0,
        //     'user_id' => 1,            
        //     // ...
        //     'role_id' => 4,
        //     'remember_token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // User::create([
        //     'token' => Str::random(10),
        //     'fullname' => 'Frédéric',
        //     'email' => 'fiacrearistide53@gmail.com',
        //     'password' => Hash::make('password'),
        //     'sexe' => 'femme',
        //     'etat' => true,
        //     // ...            
        //     'phone' => '+2290162521496',
        //     'balance' => 0,
        //     'caution_balance' => 0,
        //     'reward_points' => 0,
        //     'user_id' => null,            
        //     // ...
        //     'role_id' => 4,
        //     'remember_token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);

        // User::create([
        //     'token' => Str::random(10),
        //     'fullname' => 'Gérome Francis',
        //     'email' => 'ravitbenin2025@gmail.com',
        //     'password' => Hash::make('password'),
        //     'sexe' => 'homme',
        //     'etat' => true,
        //     // ...            
        //     'phone' => '+2290157856941',
        //     'balance' => 0,
        //     'caution_balance' => 0,
        //     'reward_points' => 0,
        //     'user_id' => null,            
        //     // ...
        //     'role_id' => 3,
        //     'remember_token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);
    }
}
