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
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => '209',
                'nama_warna' => 'Ebony Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => '583',
                'nama_warna' => 'Exotic Beige Mica',
                'kelompokwarna' => "Beige (krem)",
            ],
            [
                'kode_warna' => 'B72',
                'nama_warna' => 'Light Blue Met',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => 'B77',
                'nama_warna' => 'Electric Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => 'B79',
                'nama_warna' => 'Dark Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => 'R40',
                'nama_warna' => 'Red',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'R53',
                'nama_warna' => 'Oozy Orange Mica',
                'kelompokwarna' => "Orange (oranye)",
            ],
            [
                'kode_warna' => 'R54',
                'nama_warna' => 'Dark Red Mica',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'R56',
                'nama_warna' => 'Maroon Pearl',
                'kelompokwarna' => "Red (merah)",
            ],


        /**
        * 11-20
        */
            [
                'kode_warna' => 'R69',
                'nama_warna' => 'Red Mica',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'R71',
                'nama_warna' => 'Orange Mica',
                'kelompokwarna' => "Orange (oranye)",
            ],
            [
                'kode_warna' => 'S28',
                'nama_warna' => 'Glittering Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => 'S33',
                'nama_warna' => 'Dark Grey',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => 'S37',
                'nama_warna' => 'Grey Mica',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => 'T23',
                'nama_warna' => 'Champagne Met',
                'kelompokwarna' => "Beige (krem)",
            ],
            [
                'kode_warna' => 'W09',
                'nama_warna' => 'White',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => 'X12',
                'nama_warna' => 'Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => 'X13',
                'nama_warna' => 'Black',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => 'Y07',
                'nama_warna' => 'Yellow',
                'kelompokwarna' => "Yellow (kuning)",
            ],



        /**
        * 21-30
        */
            [
                'kode_warna' => 'FERRED',
                'nama_warna' => 'Ferrari Red',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => '36C',
                'nama_warna' => 'Metropolitan Grey Mica',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => 'NH578',
                'nama_warna' => 'Taffeta White',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => 'NH630M?',
                'nama_warna' => 'Silverstone',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => 'NH630M',
                'nama_warna' => 'Orchid White 3C',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => 'NH797M',
                'nama_warna' => 'Modern Steel',
                'kelompokwarna' => 'Grey (abu-abu)',
            ],
            [
                'kode_warna' => 'NH830M',
                'nama_warna' => 'Lunar Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => 'R513',
                'nama_warna' => 'Rally Red',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'Y75',
                'nama_warna' => 'Carnival Yellow',
                'kelompokwarna' => "Yellow (kuning)",
            ],
            [
                'kode_warna' => 'BG',
                'nama_warna' => 'Stone Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],


        /**
        * 31-40
        */
            [
                'kode_warna' => '527',
                'nama_warna' => 'Splash White',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => '529',
                'nama_warna' => 'Titanium Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => '530',
                'nama_warna' => 'Mineral Grey Metalic',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => '541',
                'nama_warna' => 'Ash Beige Metalic',
                'kelompokwarna' => "Beige (krem)",
            ],
            [
                'kode_warna' => '560',
                'nama_warna' => 'Havana Brown',
                'kelompokwarna' => 'Brown (cokelat)',
            ],
            [
                'kode_warna' => '729',
                'nama_warna' => 'Arc White',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => '810',
                'nama_warna' => 'Champagne Mica',
                'kelompokwarna' => "Beige (krem)",
            ],
            [
                'kode_warna' => '41V',
                'nama_warna' => 'Soul Red 3C',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'P19',
                'nama_warna' => 'Red Pearl',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'W81',
                'nama_warna' => 'Silky White',
                'kelompokwarna' => "White (putih)",
            ],


        /**
        * 41-50
        */
            [
                'kode_warna' => 'X37',
                'nama_warna' => 'Diamond Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => 'U17',
                'nama_warna' => 'Titanium Grey',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => '661-B65M',
                'nama_warna' => 'Satelite Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => 'B20',
                'nama_warna' => 'Cool Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => 'EV0',
                'nama_warna' => 'Beige Mica',
                'kelompokwarna' => "Beige (krem)",
            ],
            [
                'kode_warna' => 'K21',
                'nama_warna' => 'Grey',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => 'EAR',
                'nama_warna' => 'Brown',
                'kelompokwarna' => 'Brown (cokelat)',
            ],
            [
                'kode_warna' => 'D66',
                'nama_warna' => 'Radiant Red Mica',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => 'Z2S',
                'nama_warna' => 'Silky Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => 'ZBM',
                'nama_warna' => 'Bronze Brown',
                'kelompokwarna' => 'Brown (cokelat)',
            ],

        /**
        * 51-60
        */
            [
                'kode_warna' => 'ZYZ',
                'nama_warna' => 'Magma Grey',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => 'ZZA',
                'nama_warna' => 'Pearl Glorious Brown',
                'kelompokwarna' => 'Brown (cokelat)',
            ],
            [
                'kode_warna' => '040',
                'nama_warna' => 'Super White',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => '070',
                'nama_warna' => 'White Crystal Shine',
                'kelompokwarna' => "White (putih)",
            ],
            [
                'kode_warna' => '1C0',
                'nama_warna' => 'Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => '1D6',
                'nama_warna' => 'Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => '1E3',
                'nama_warna' => 'Dark Grey Mica',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => '1E7',
                'nama_warna' => 'Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => '1F8',
                'nama_warna' => 'Medium Silver',
                'kelompokwarna' => "Metalic Silver",
            ],
            [
                'kode_warna' => '1G3',
                'nama_warna' => 'Magnetic Grey',
                'kelompokwarna' => "Grey (abu-abu)",
            ],


        /**
        * 61-70
        */
            [
                'kode_warna' => '1H2',
                'nama_warna' => 'Dark Steel Mica',
                'kelompokwarna' => 'Grey (abu-abu)',
            ],
            [
                'kode_warna' => '1J3',
                'nama_warna' => 'Grey Metalic',
                'kelompokwarna' => "Grey (abu-abu)",
            ],
            [
                'kode_warna' => '1K0',
                'nama_warna' => 'Metal Stream',
                'kelompokwarna' => 'Grey (abu-abu)',
            ],
            [
                'kode_warna' => '209',
                'nama_warna' => 'Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => '215',
                'nama_warna' => 'Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => '218',
                'nama_warna' => 'Attitude Black Mica',
                'kelompokwarna' => "Black (hitam)",
            ],
            [
                'kode_warna' => '3Q3',
                'nama_warna' => 'Dark Red Mica',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => '3S1',
                'nama_warna' => 'Red Mica',
                'kelompokwarna' => "Red (merah)",
            ],
            [
                'kode_warna' => '4R8',
                'nama_warna' => 'Orange Mica',
                'kelompokwarna' => "Orange (oranye)",
            ],
            [
                'kode_warna' => '4T3',
                'nama_warna' => 'Bronze Mica',
                'kelompokwarna' => 'Bronze (perunggu)',
            ],


        /**
        * 71-80
        */
            [
                'kode_warna' => '4U3',
                'nama_warna' => 'Dark Brown Mica',
                'kelompokwarna' => 'Brown (cokelat)',
            ],
            [
                'kode_warna' => '4W9',
                'nama_warna' => 'Phantom Brown Mica',
                'kelompokwarna' => 'Brown (cokelat)',
            ],
            [
                'kode_warna' => '6W4',
                'nama_warna' => 'Alumina Jade',
                'kelompokwarna' => 'Grey (abu-abu)',
            ],
            [
                'kode_warna' => '8P1',
                'nama_warna' => 'Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => '8P4',
                'nama_warna' => 'Dark Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => '8V6',
                'nama_warna' => 'Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => '8X2',
                'nama_warna' => 'Nebula Blue Mica',
                'kelompokwarna' => "Blue (biru)",
            ],
            [
                'kode_warna' => '9H4',
                'nama_warna' => 'Red',
                'kelompokwarna' => "Red (merah)",
            ],
        ];

        foreach ($warna as $w) {
            Warna::create($w);
        }


    }
}
