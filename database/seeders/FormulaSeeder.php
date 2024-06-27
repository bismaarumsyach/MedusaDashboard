<?php

namespace Database\Seeders;

use App\Models\Formula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FormulaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $formula = [
            [
                'idusers' => '1',
                'kode_warna' => 'R40',
                'idmobil' => '1',
                'idmodel' => '1',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'R40',
                'idmobil' => '1',
                'idmodel' => '1',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'R54',
                'idmobil' => '1',
                'idmodel' => '1',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'R71',
                'idmobil' => '1',
                'idmodel' => '2',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'R71',
                'idmobil' => '1',
                'idmodel' => '2',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'R71',
                'idmobil' => '1',
                'idmodel' => '2',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'S28',
                'idmobil' => '1',
                'idmodel' => '3',
            ],
            [
                'idusers' => '1',
                'kode_warna' => 'S28',
                'idmobil' => '1',
                'idmodel' => '3',
            ],

        ];

        foreach ($formula as $f) {
            Formula::create($f);
        }
    }
}
