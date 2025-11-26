<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Category;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $categoryIncome = Category::where('type', 'income')->first();
        $categoryExpense = Category::where('type', 'expense')->first();

        if ($user && $categoryIncome && $categoryExpense) {
            DB::table('transactions')->insert([
                // Transaksi Pemasukan
                [
                    'type' => 'income',
                    'amount' => 10000000,
                    'date' => '2025-10-01',
                    'description' => 'Gaji Bulan Oktober',
                    'category_id' => $categoryIncome->id,
                    'user_id' => $user->id,
                    'receipt_number' => 'INV001',
                    'items' => json_encode([]),
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                // Transaksi Pengeluaran
                [
                    'type' => 'expense',
                    'amount' => 500000,
                    'date' => '2025-10-15',
                    'description' => 'Belanja ATK kantor',
                    'category_id' => $categoryExpense->id,
                    'user_id' => $user->id,
                    'receipt_number' => 'RCP001',
                    'items' => json_encode(['name' => 'Kertas HVS A4', 'qty' => 5]),
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            ]);
        }
    }
}