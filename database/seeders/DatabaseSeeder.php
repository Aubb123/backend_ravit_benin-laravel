<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Début Seeders
        $this->call([
            CountrySeeder::class,
            DepartmentSeeder::class,
            MunicipalitySeeder::class,
            DistrictSeeder::class,
            // ...
            ObjetSeeder::class,
            FreeDeliveryDaySeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            FaqSeeder::class,
            // SubscribeSeeder::class,
            // CategorySeeder::class,
            // TagSeeder::class,
            // BlogSeeder::class,
            // TaggableSeeder::class,
            // CommentSeeder::class,
            // ReplySeeder::class,
            // ContactSeeder::class,
            // ...
            // SupplierSeeder::class,
            // ProductSeeder::class,
            // ProductSupplierSeeder::class,
            // ImageSeeder::class,
            // PackSeeder::class,
            // PackProductSeeder::class,
            // ...
            PaymentMethodSeeder::class,
            // OrderSeeder::class,
            // OrderDeliverieSeeder::class,
            // TransactionSeeder::class,
            // DeliverieSeeder::class,
            // DeliveryConfirmationSeeder::class,
            // RewardSeeder::class,
            // ClaimSeeder::class,
            SettingSeeder::class,
        ]);
        // Fin Seeders
    }
}
