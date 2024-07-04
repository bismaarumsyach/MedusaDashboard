<?php

namespace Database\Seeders;

use App\Models\Merek;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MerkMobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $merek = [
            [
                'merek' => 'CHEVROLET'
            ],
            [
                'merek' => 'DAIHATSU'
            ],
            [
                'merek' => 'FERRARI'
            ],
            [
                'merek' => 'FORD'
            ],
            [
                'merek' => 'HONDA'
            ],
            [
                'merek' => 'HYUNDAI'
            ],
            [
                'merek' => 'ISUZU'
            ],
            [
                'merek' => 'MAZDA'
            ],
            [
                'merek' => 'MITSUBISHI'
            ],
            [
                'merek' => 'NISSAN'
            ],
            [
                'merek' => 'SUZUKI'
            ],
            [
                'merek' => 'TOYOTA'
            ],

        ];

        foreach ($merek as $merek) {
            Merek::create($merek);
        }
    }
}
