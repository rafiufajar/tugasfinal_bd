<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user admin
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Buat kategori income
        $categories_income = [
            Category::create(['name' => 'Gaji', 'type' => 'income']),
            Category::create(['name' => 'Bonus', 'type' => 'income']),
            Category::create(['name' => 'Investasi', 'type' => 'income']),
        ];

        // Buat kategori expense
        $categories_expense = [
            Category::create(['name' => 'Makan', 'type' => 'expense']),
            Category::create(['name' => 'Transportasi', 'type' => 'expense']),
            Category::create(['name' => 'Listrik', 'type' => 'expense']),
            Category::create(['name' => 'Internet', 'type' => 'expense']),
            Category::create(['name' => 'Hiburan', 'type' => 'expense']),
        ];

        // Buat transaksi income
        Transaction::create([
            'user_id' => $user->id,
            'date' => now()->subDays(10),
            'type' => 'income',
            'category_id' => $categories_income[0]->id,
            'description' => 'Gaji bulan Desember',
            'amount' => 5000000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'date' => now()->subDays(5),
            'type' => 'income',
            'category_id' => $categories_income[1]->id,
            'description' => 'Bonus akhir tahun',
            'amount' => 2000000,
        ]);

        // Buat transaksi expense
        Transaction::create([
            'user_id' => $user->id,
            'date' => now()->subDays(8),
            'type' => 'expense',
            'category_id' => $categories_expense[0]->id,
            'description' => 'Makan di restoran',
            'amount' => 150000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'date' => now()->subDays(7),
            'type' => 'expense',
            'category_id' => $categories_expense[1]->id,
            'description' => 'Bensin motor',
            'amount' => 100000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'date' => now()->subDays(3),
            'type' => 'expense',
            'category_id' => $categories_expense[2]->id,
            'description' => 'Tagihan listrik',
            'amount' => 500000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'date' => now()->subDays(2),
            'type' => 'expense',
            'category_id' => $categories_expense[3]->id,
            'description' => 'Paket internet bulanan',
            'amount' => 250000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'date' => now(),
            'type' => 'expense',
            'category_id' => $categories_expense[4]->id,
            'description' => 'Tiket bioskop',
            'amount' => 80000,
        ]);
    }
}
