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
                'merk' => 'CHEVROLET',
                'model' => '',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'Sirion',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'Xenia',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => '',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'Ayla',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'Terios',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'Sigra',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'Luxio',
            ],
            [
                'merk' => 'DAIHATSU',
                'model' => 'New Xenia',
            ],
            [
                'merk' => 'FERRARI',
                'model' => '',
            ],

            /* 11-20*/
            [
                'merk' => 'FORD',
                'model' => 'Fiesta',
            ],
            [
                'merk' => 'HONDA',
                'model' => 'Mobilio',
            ],
            [
                'merk' => 'HONDA',
                'model' => 'HR-V',
            ],
            [
                'merk' => 'HONDA',
                'model' => '',
            ],
            [
                'merk' => 'HONDA',
                'model' => 'CR-V',
            ],
            [
                'merk' => 'HONDA',
                'model' => 'JAZZ',
            ],
            [
                'merk' => 'HONDA',
                'model' => 'JAZZ RS',
            ],
            [
                'merk' => 'HONDA',
                'model' => 'Brio',
            ],
            [
                'merk' => 'HYUNDAI',
                'model' => '',
            ],
            [
                'merk' => 'ISUZU',
                'model' => 'MU-X',
            ],


            /* 2*/
            [
                'merk' => 'ISUZU',
                'model' => 'ELF',
            ],
            [
                'merk' => 'ISUZU',
                'model' => 'Panther',
            ],
            [
                'merk' => 'ISUZU',
                'model' => 'TRAGA',
            ],
            [
                'merk' => 'ISUZU',
                'model' => 'Truck Giga',
            ],
            [
                'merk' => 'MAZDA',
                'model' => '',
            ],
            [
                'merk' => 'MITSUBISHI',
                'model' => 'Mirage',
            ],
            [
                'merk' => 'MITSUBISHI',
                'model' => 'Pajero Sport',
            ],
            [
                'merk' => 'MITSUBISHI',
                'model' => 'Xpander',
            ],
            [
                'merk' => 'MITSUBISHI',
                'model' => '',
            ],
            [
                'merk' => 'NISSAN',
                'model' => 'Terrano',
            ],
            [
                'merk' => 'NISSAN',
                'model' => 'Livina',
            ],

            /* 3*/
            [
                'merk' => 'NISSAN',
                'model' => 'X-Trail',
            ],
            [
                'merk' => 'NISSAN',
                'model' => 'Juke',
            ],
            [
                'merk' => 'SUZUKI',
                'model' => 'APV',
            ],
            [
                'merk' => 'SUZUKI',
                'model' => 'Ertiga',
            ],
            [
                'merk' => 'SUZUKI',
                'model' => '',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Innova',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Vellfire',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Alphard',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => '',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Vios',
            ],


            /* 4*/
            [
                'merk' => 'TOYOTA',
                'model' => 'Avanza',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Calya',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Etios',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Fortuner',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Rush',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Yaris',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Sienta',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Kijang',
            ],
            [
                'merk' => 'TOYOTA',
                'model' => 'Dyna',
            ],
        ];

        foreach ($mobil as $m) {
            Mobil::create($m);
        }


    }


    
}