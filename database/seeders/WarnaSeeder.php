<?php

namespace Database\Seeders;

use App\Models\Warna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarnaSeeder extends Seeder
{
    /**
     * 1-10
     */
    public function run(): void
    {
        $warna = [
            [
                'kode_warna' => 'CHEVWHITE',
                'nama_warna' => 'White',
            ],
            [
                'kode_warna' => '209',
                'nama_warna' => 'Ebony Black Mica',
            ],
            [
                'kode_warna' => '583',
                'nama_warna' => 'Exotic Beige Mica',
            ],
            [
                'kode_warna' => 'B72',
                'nama_warna' => 'Light Blue Met',
            ],
            [
                'kode_warna' => 'B77',
                'nama_warna' => 'Electric Blue Mica',
            ],
            [
                'kode_warna' => 'B79',
                'nama_warna' => 'Dark Blue Mica',
            ],
            [
                'kode_warna' => 'R40',
                'nama_warna' => 'Red',
            ],
            [
                'kode_warna' => 'R53',
                'nama_warna' => 'Oozy Orange Mica',
            ],
            [
                'kode_warna' => 'R54',
                'nama_warna' => 'Dark Red Mica',
            ],
            [
                'kode_warna' => 'R56',
                'nama_warna' => 'Maroon Pearl',
            ],


        /**
        * 11-20
        */
            [
                'kode_warna' => 'R69',
                'nama_warna' => 'Red Mica',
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
            [
                'kode_warna' => 'S37',
                'nama_warna' => 'Grey Mica',
            ],
            [
                'kode_warna' => 'T23',
                'nama_warna' => 'Champagne Met',
            ],
            [
                'kode_warna' => 'W09',
                'nama_warna' => 'White',
            ],
            [
                'kode_warna' => 'X12',
                'nama_warna' => 'Black Mica',
            ],
            [
                'kode_warna' => 'X13',
                'nama_warna' => 'Black',
            ],
            [
                'kode_warna' => 'Y07',
                'nama_warna' => 'Yellow',
            ],



        /**
        * 21-30
        */
            [
                'kode_warna' => 'FERRED',
                'nama_warna' => 'Ferrari Red',
            ],
            [
                'kode_warna' => '36C',
                'nama_warna' => 'Metropolitan Grey Mica',
            ],
            [
                'kode_warna' => 'NH578',
                'nama_warna' => 'Taffeta White',
            ],
            [
                'kode_warna' => 'NH630M?',
                'nama_warna' => 'Silverstone',
            ],
            [
                'kode_warna' => 'NH630M',
                'nama_warna' => 'Orchid White 3C',
            ],
            [
                'kode_warna' => 'NH797M',
                'nama_warna' => 'Modern Steel',
            ],
            [
                'kode_warna' => 'NH830M',
                'nama_warna' => 'Lunar Silver',
            ],
            [
                'kode_warna' => 'R513',
                'nama_warna' => 'Rally Red',
            ],
            [
                'kode_warna' => 'Y75',
                'nama_warna' => 'Carnival Yellow',
            ],
            [
                'kode_warna' => 'BG',
                'nama_warna' => 'Stone Black Mica',
            ],


        /**
        * 31-40
        */
            [
                'kode_warna' => '527',
                'nama_warna' => 'Splash White',
            ],
            [
                'kode_warna' => '529',
                'nama_warna' => 'Titanium Silver',
            ],
            [
                'kode_warna' => '530',
                'nama_warna' => 'Mineral Grey Metalic',
            ],
            [
                'kode_warna' => '541',
                'nama_warna' => 'Ash Beige Metalic',
            ],
            [
                'kode_warna' => '560',
                'nama_warna' => 'Havana Brown',
            ],
            [
                'kode_warna' => '729',
                'nama_warna' => 'Arc White',
            ],
            [
                'kode_warna' => '810',
                'nama_warna' => 'Champagne Mica',
            ],
            [
                'kode_warna' => '41V',
                'nama_warna' => 'Soul Red 3C',
            ],
            [
                'kode_warna' => 'P19',
                'nama_warna' => 'Red Pearl',
            ],
            [
                'kode_warna' => 'W81',
                'nama_warna' => 'Silky White',
            ],


        /**
        * 41-50
        */
            [
                'kode_warna' => 'X37',
                'nama_warna' => 'Diamond Black Mica',
            ],
            [
                'kode_warna' => 'U17',
                'nama_warna' => 'Titanium Grey',
            ],
            [
                'kode_warna' => '661-B65M',
                'nama_warna' => 'Satelite Blue Mica',
            ],
            [
                'kode_warna' => 'B20',
                'nama_warna' => 'Cool Black Mica',
            ],
            [
                'kode_warna' => 'EV0',
                'nama_warna' => 'Beige Mica',
            ],
            [
                'kode_warna' => 'K21',
                'nama_warna' => 'Grey',
            ],
            [
                'kode_warna' => 'EAR',
                'nama_warna' => 'Brown',
            ],
            [
                'kode_warna' => 'D66',
                'nama_warna' => 'Radiant Red Mica',
            ],
            [
                'kode_warna' => 'Z2S',
                'nama_warna' => 'Silky Silver',
            ],
            [
                'kode_warna' => 'ZBM',
                'nama_warna' => 'Bronze Brown',
            ],

        /**
        * 51-60
        */
            [
                'kode_warna' => 'ZYZ',
                'nama_warna' => 'Magma Grey',
            ],
            [
                'kode_warna' => 'ZZA',
                'nama_warna' => 'Pearl Glorious Brown',
            ],
            [
                'kode_warna' => '040',
                'nama_warna' => 'Super White',
            ],
            [
                'kode_warna' => '070',
                'nama_warna' => 'White Crystal Shine',
            ],
            [
                'kode_warna' => '1C0',
                'nama_warna' => 'Silver',
            ],
            [
                'kode_warna' => '1D6',
                'nama_warna' => 'Silver',
            ],
            [
                'kode_warna' => '1E3',
                'nama_warna' => 'Dark Grey Mica',
            ],
            [
                'kode_warna' => '1E7',
                'nama_warna' => 'Silver',
            ],
            [
                'kode_warna' => '1F8',
                'nama_warna' => 'Medium Silver',
            ],
            [
                'kode_warna' => '1G3',
                'nama_warna' => 'Magnetic Grey',
            ],


        /**
        * 61-70
        */
            [
                'kode_warna' => '1H2',
                'nama_warna' => 'Dark Steel Mica',
            ],
            [
                'kode_warna' => '1J3',
                'nama_warna' => 'Grey Metalic',
            ],
            [
                'kode_warna' => '1K0',
                'nama_warna' => 'Metal Stream',
            ],
            [
                'kode_warna' => '209',
                'nama_warna' => 'Black Mica',
            ],
            [
                'kode_warna' => '215',
                'nama_warna' => 'Black Mica',
            ],
            [
                'kode_warna' => '218',
                'nama_warna' => 'Attitude Black Mica',
            ],
            [
                'kode_warna' => '3Q3',
                'nama_warna' => 'Dark Red Mica',
            ],
            [
                'kode_warna' => '3S1',
                'nama_warna' => 'Red Mica',
            ],
            [
                'kode_warna' => '4R8',
                'nama_warna' => 'Orange Mica',
            ],
            [
                'kode_warna' => '4T3',
                'nama_warna' => 'Bronze Mica',
            ],


        /**
        * 71-80
        */
            [
                'kode_warna' => '4U3',
                'nama_warna' => 'Dark Brown Mica',
            ],
            [
                'kode_warna' => '4W9',
                'nama_warna' => 'Phantom Brown Mica',
            ],
            [
                'kode_warna' => '6W4',
                'nama_warna' => 'Alumina Jade',
            ],
            [
                'kode_warna' => '8P1',
                'nama_warna' => 'Blue Mica',
            ],
            [
                'kode_warna' => '8P4',
                'nama_warna' => 'Dark Blue Mica',
            ],
            [
                'kode_warna' => '8V6',
                'nama_warna' => 'Blue Mica',
            ],
            [
                'kode_warna' => '8X2',
                'nama_warna' => 'Nebula Blue Mica',
            ],
            [
                'kode_warna' => '9H4',
                'nama_warna' => 'Red',
            ],
        ];

        foreach ($warna as $w) {
            Warna::create($w);
        }


    }
}
