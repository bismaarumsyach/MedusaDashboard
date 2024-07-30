<?php

namespace Database\Seeders;

use App\Models\KelompokWarna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelompokWarnaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $klpwrna = [
            [
                'kelompokwarna' => 'White (putih)',
            ],
            [
                'kelompokwarna' => 'Black (hitam)',
            ],
            [
                'kelompokwarna' => 'Beige (krem)',
            ],
            [
                'kelompokwarna' => 'Blue (biru)',
            ],
            [
                'kelompokwarna' => 'Red (merah)',
            ],

            [
                'kelompokwarna' => 'Orange (oranye)',
            ],
            [
                'kelompokwarna' => 'Grey (abu-abu)',
            ],
            [
                'kelompokwarna' => 'Yellow (kuning)',
            ],
            [
                'kelompokwarna' => 'Green (hijau)',
            ],
            [
                'kelompokwarna' => 'Metalic Silver',
            ],
            [
                'kelompokwarna' => 'Brown (cokelat)',
            ],
            [
                'kelompokwarna' => 'Bronze (perunggu)',
            ],

            
         
        ];

        foreach ($klpwrna as $klpwrna) {
            KelompokWarna::create($klpwrna);
        }
    }
    
}
