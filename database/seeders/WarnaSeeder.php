<?php

namespace Database\Seeders;

use App\Models\Warna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarnaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warna = [
            [
                'kode_warna' => 'R40',
                'nama_warna' => 'Red',
            ],
            [
                'kode_warna' => 'R54',
                'nama_warna' => 'Dark Red Mica',
            ],
            [
                'kode_warna' => 'R71',
                'nama_warna' => 'Orange Mica',
            ],
            [
                'kode_warna' => 'S28',
                'nama_warna' => 'Glittering Silver',
            ],
            [
                'kode_warna' => 'S33',
                'nama_warna' => 'Dark Grey',
            ],
        ];

        foreach ($warna as $w) {
            Warna::create($w);
        }


    }
}
