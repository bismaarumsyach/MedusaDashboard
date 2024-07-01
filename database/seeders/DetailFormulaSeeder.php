<?php

namespace Database\Seeders;

use App\Models\DetailFormula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailFormulaSeeder extends Seeder
{
    /**
     * 1-5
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
                'idproduk' => '1',
            ],
            [
                'idformula' => '1',
                'idproduk' => '1',
            ],
            [
                'idformula' => '1',
                'idproduk' => '1',
            ],
            [
                'idformula' => '1',
                'idproduk' => '1',
            ],
            [
                'idformula' => '1',
                'idproduk' => '1',
            ],
         
        ];

        foreach ($detailformula as $df) {
            DetailFormula::create($df);
        }
    }
}
