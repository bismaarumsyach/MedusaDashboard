<?php

namespace Database\Seeders;

use App\Models\ModelMobil;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModelMobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $model = [
            [
                'model' => 'Sirion'
            ],
            [
                'model' => 'Xenia'
            ],
            [
                'model' => 'Ayla'
            ],
            [
                'model' => 'Terios'
            ],
            [
                'model' => 'Sigra'
            ],


            [
                'model' => 'Luxio'
            ],
            [
                'model' => 'New Xenia'
            ],
            [
                'model' => 'Fiesta'
            ],
            [
                'model' => 'Mobilio'
            ],
            [
                'model' => 'HR-V'
            ],

            [
                'model' => 'CR-V'
            ],
            [
                'model' => 'JAZZ'
            ],
            [
                'model' => 'JAZZ RS'
            ],
            [
                'model' => 'Brio'
            ],
            [
                'model' => 'MU-X'
            ],


            [
                'model' => 'ELF'
            ],
            [
                'model' => 'Panther'
            ],
            [
                'model' => 'TRAGA'
            ],
            [
                'model' => 'Truck Giga'
            ],
            [
                'model' => 'Mirage'
            ],


            [
                'model' => 'Pajero Sport'
            ],
            [
                'model' => 'Xpander'
            ],
            [
                'model' => 'Terrano'
            ],
            [
                'model' => 'Livina'
            ],
            [
                'model' => 'X-Trail'
            ],


            [
                'model' => 'Juke'
            ],
            [
                'model' => 'APV'
            ],
            [
                'model' => 'Ertiga'
            ],
            [
                'model' => 'Innova'
            ],
            [
                'model' => 'Vellfire'
            ],


            [
                'model' => 'Alphard'
            ],
            [
                'model' => 'Vios'
            ],
            [
                'model' => 'Avanza'
            ],
            [
                'model' => 'Calya'
            ],
            [
                'model' => 'Etios'
            ],


            [
                'model' => 'Fortuner'
            ],
            [
                'model' => 'Rush'
            ],
            [
                'model' => 'Yaris'
            ],
            [
                'model' => 'Sienta'
            ],
            [
                'model' => 'Kijang'
            ],


            [
                'model' => 'Dyna'
            ],

        ];

        foreach ($model as $model) {
            ModelMobil::create($model);
        }
    }
}
