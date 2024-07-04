<?php

namespace Database\Seeders;

use App\Models\DetailMobil;
use App\Models\Mobil;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MobilSeeder extends Seeder
{
    /**
     * 1
     */
    public function run(): void
    {
        $mobil = [
            [
                'merek' => 'CHEVROLET',
                'model' => null,
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'Sirion',
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'Xenia',
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => null,
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'Ayla',
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'Terios',
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'Sigra',
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'Luxio',
            ],
            [
                'merek' => 'DAIHATSU',
                'model' => 'New Xenia',
            ],
            [
                'merek' => 'FERRARI',
                'model' => null,
            ],

            /* 11-20*/
            [
                'merek' => 'FORD',
                'model' => 'Fiesta',
            ],
            [
                'merek' => 'HONDA',
                'model' => 'Mobilio',
            ],
            [
                'merek' => 'HONDA',
                'model' => 'HR-V',
            ],
            [
                'merek' => 'HONDA',
                'model' => null,
            ],
            [
                'merek' => 'HONDA',
                'model' => 'CR-V',
            ],
            [
                'merek' => 'HONDA',
                'model' => 'JAZZ',
            ],
            [
                'merek' => 'HONDA',
                'model' => 'JAZZ RS',
            ],
            [
                'merek' => 'HONDA',
                'model' => 'Brio',
            ],
            [
                'merek' => 'HYUNDAI',
                'model' => null,
            ],
            [
                'merek' => 'ISUZU',
                'model' => 'MU-X',
            ],


            /* 2*/
            [
                'merek' => 'ISUZU',
                'model' => 'ELF',
            ],
            [
                'merek' => 'ISUZU',
                'model' => 'Panther',
            ],
            [
                'merek' => 'ISUZU',
                'model' => 'TRAGA',
            ],
            [
                'merek' => 'ISUZU',
                'model' => 'Truck Giga',
            ],
            [
                'merek' => 'MAZDA',
                'model' => null,
            ],
            [
                'merek' => 'MITSUBISHI',
                'model' => 'Mirage',
            ],
            [
                'merek' => 'MITSUBISHI',
                'model' => 'Pajero Sport',
            ],
            [
                'merek' => 'MITSUBISHI',
                'model' => 'Xpander',
            ],
            [
                'merek' => 'MITSUBISHI',
                'model' => null,
            ],
            [
                'merek' => 'NISSAN',
                'model' => 'Terrano',
            ],
            [
                'merek' => 'NISSAN',
                'model' => 'Livina',
            ],

            /* 3*/
            [
                'merek' => 'NISSAN',
                'model' => 'X-Trail',
            ],
            [
                'merek' => 'NISSAN',
                'model' => 'Juke',
            ],
            [
                'merek' => 'SUZUKI',
                'model' => 'APV',
            ],
            [
                'merek' => 'SUZUKI',
                'model' => 'Ertiga',
            ],
            [
                'merek' => 'SUZUKI',
                'model' => null,
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Innova',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Vellfire',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Alphard',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => null,
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Vios',
            ],


            /* 4*/
            [
                'merek' => 'TOYOTA',
                'model' => 'Avanza',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Calya',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Etios',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Fortuner',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Rush',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Yaris',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Sienta',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Kijang',
            ],
            [
                'merek' => 'TOYOTA',
                'model' => 'Dyna',
            ],
        ];

        foreach ($mobil as $m) {
            Mobil::create($m);
        }


    }


    
}