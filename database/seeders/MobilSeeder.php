<?php

namespace Database\Seeders;

use App\Models\DetailMobil;
use App\Models\Mobil;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mobil = [
            [
                'merk' => 'DAIHATSU',
            ],
        ];

        foreach ($mobil as $m) {
            Mobil::create($m);
        }


    }


    
}