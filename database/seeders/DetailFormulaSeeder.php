<?php

namespace Database\Seeders;

use App\Models\DetailFormula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailFormulaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $detailformula = [
            [
                'idformula' => '1',
                'idproduk' => '1',
            ],
            [
                'idformula' => '1',
                'idproduk' => '50',
            ],
            [
                'idformula' => '1',
                'idproduk' => '64',
            ],
        ];

        foreach ($detailformula as $df) {
            DetailFormula::create($df);
        }
    }
}
