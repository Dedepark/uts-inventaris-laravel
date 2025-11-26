<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user pertama sebagai pemilik kategori
        $user = User::first();

        if ($user) {
            DB::table('categories')->insert([
                ['name' => 'Gaji', 'type' => 'income', 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Penjualan Barang', 'type' => 'income', 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Operasional Kantor', 'type' => 'expense', 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Beli ATK', 'type' => 'expense', 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}