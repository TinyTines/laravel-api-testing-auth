<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kita matikan semua kode bawaan Laravel dan hanya memanggil seeder milikmu
        
        $this->call([
            UserSeeder::class,
        ]);
    }
}