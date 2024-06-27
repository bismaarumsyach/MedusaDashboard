<?php

namespace Database\Seeders;

use App\Models\DetailMobil;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailMobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $detailmobil = [
            [
                'idmobil' => '1',
                'model' => '',
            ],
            [
                'idmobil' => '1',
                'model' => 'Ayla',
            ],
            [
                'idmobil' => '1',
                'model' => 'Sigra',
            ],
        ];

        foreach ($detailmobil as $dm) {
            DetailMobil::create($dm);
        }


    }
}
