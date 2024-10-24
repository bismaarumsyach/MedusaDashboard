<?php

namespace Database\Seeders;

use App\Models\DetailFormula;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            //DummyUsersSeeder::class,
            MerkMobilSeeder::class,
            ModelMobilSeeder::class,
            MobilSeeder::class,
            KelompokWarnaSeeder::class,
            WarnaSeeder::class,
            JenisProdukSeeder::class,
            ProdukSeeder::class,
            CoatSeeder::class,
            FormulaSeeder::class,
            DetailFormulaSeeder::class,
            RasioSeeder::class,
            
            // Tambahkan seeder lainnya di sini
        ]);

       
    }
}
