<?php

namespace Database\Seeders;

use App\Models\PackProduct;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PackProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = getDateTime();

        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 2,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 3,
            'qty' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 4,
            'qty' => 5,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 6,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 9,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 10,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 11,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 12,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 16,
            'qty' => 5,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 18,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 20,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 21,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 23,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 24,
            'qty' => 5,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 26,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 28,
            'qty' => 5,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 37,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 40,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 43,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 45,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 55,
            'qty' => 15,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 66,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 1,
            'product_id' => 67,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        // PackProduct::create([
        //     'pack_id' => 1,
        //     'product_id' => 1,
        //     'qty' => 2,
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);


        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        PackProduct::create([
            'pack_id' => 2,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 2,
            'product_id' => 6,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 2,
            'product_id' => 7,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 2,
            'product_id' => 8,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 2,
            'product_id' => 9,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 2,
            'product_id' => 10,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        PackProduct::create([
            'pack_id' => 3,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 3,
            'product_id' => 11,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 3,
            'product_id' => 12,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 3,
            'product_id' => 13,
            'qty' => 6,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 3,
            'product_id' => 14,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 3,
            'product_id' => 15,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 


        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 6,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 9,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 11,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 12,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 15,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 25,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 39,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 54,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 57,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 58,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 61,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 64,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        PackProduct::create([
            'pack_id' => 4,
            'product_id' => 65,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        PackProduct::create([
            'pack_id' => 5,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 2,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 3,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 7,
            'qty' => 20,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 10,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 11,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 12,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 13,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 15,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 16,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 18,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 19,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 20,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 21,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 25,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 26,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 27,
            'qty' => 5,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 28,
            'qty' => 20,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 31,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 32,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 34,
            'qty' => 10,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 35,
            'qty' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 37,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 38,
            'qty' => 2,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 39,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 40,
            'qty' => 3,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 66,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 67,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 68,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 69,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 70,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 71,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        
        PackProduct::create([
            'pack_id' => 6,
            'product_id' => 72,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);        

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        PackProduct::create([
            'pack_id' => 7,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);  

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        PackProduct::create([
            'pack_id' => 8,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]); 

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 

        PackProduct::create([
            'pack_id' => 9,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]); 

        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        // 
        
        PackProduct::create([
            'pack_id' => 10,
            'product_id' => 1,
            'qty' => 1,
            'token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]); 



        // PackProduct::create([
        //     'pack_id' => 1,
        //     'product_id' => 1,
        //     'qty' => 2,
        //     'token' => Str::random(10),
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);
        
    }
}
