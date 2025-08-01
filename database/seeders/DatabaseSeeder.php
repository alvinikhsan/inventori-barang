<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder yang sudah kamu buat saja
        $this->call([
            ManagerSeeder::class, // pastikan seeder ini sudah dibuat
        ]);
    }
}
