<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            DB::table('items')->insert([
                ['name' => 'Laptop ASUS', 'category' => 'Elektronik', 'price' => 15000000, 'cost' => 14000000, 'stock' => 5, 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Mouse Logitech', 'category' => 'Aksesoris', 'price' => 250000, 'cost' => 200000, 'stock' => 20, 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}