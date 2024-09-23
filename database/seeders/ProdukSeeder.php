<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produk = [
            /**no 1 sampai 20*/
            [
                'kode_produk' => 'MD1',
                'massa_jenis' => 1.172,
                'jenis_produk' => 8,
                'warna_cat' => 'White HS'
            ],
            [
                'kode_produk' => 'MD2',
                'massa_jenis' => 0.966,
                'jenis_produk' => 8,
                'warna_cat' => 'White LS'
            ],
            [
                'kode_produk' => 'MD3',
                'massa_jenis' => 1.031,
                'jenis_produk' => 8,
                'warna_cat' => 'Crystalline Frost'
            ],
            [
                'kode_produk' => 'MD5',
                'massa_jenis' => 0.923,
                'jenis_produk' => 8,
                'warna_cat' => 'Jet Black'
            ],
            [
                'kode_produk' => 'MD6',
                'massa_jenis' => 0.945,
                'jenis_produk' => 8,
                'warna_cat' => 'Black HS'
            ],
            [
                'kode_produk' => 'MD7',
                'massa_jenis' => 0.908,
                'jenis_produk' => 8,
                'warna_cat' => 'Black LS'
            ],
            [
                'kode_produk' => 'MD10',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Fine Alumunium'
            ],
            [
                'kode_produk' => 'MD11',
                'massa_jenis' => 0.956,
                'jenis_produk' => 8,
                'warna_cat' => 'Medium Alumunium'
            ],
            [
                'kode_produk' => 'MD16',
                'massa_jenis' => 0.951,
                'jenis_produk' => 8,
                'warna_cat' => 'Medium Fine Alumunium'
            ],
            [
                'kode_produk' => 'MD13',
                'massa_jenis' => 0.952,
                'jenis_produk' => 8,
                'warna_cat' => 'Medium Coarse Alumunium'
            ],
            [
                'kode_produk' => 'MD14',
                'massa_jenis' => 0.965,
                'jenis_produk' => 8,
                'warna_cat' => 'Coarse Alumunium'
            ],
            [
                'kode_produk' => 'MD17',
                'massa_jenis' => 0.952,
                'jenis_produk' => 8,
                'warna_cat' => 'Bright Fine Alumunium'
            ],
            [
                'kode_produk' => 'MD20',
                'massa_jenis' => 0.930,
                'jenis_produk' => 8,
                'warna_cat' => 'Violet'
            ],
            [
                'kode_produk' => 'MD21',
                'massa_jenis' => 0.943,
                'jenis_produk' => 8,
                'warna_cat' => 'Violet Blue'
            ],
            [
                'kode_produk' => 'MD26',
                'massa_jenis' => 0.938,
                'jenis_produk' => 8,
                'warna_cat' => 'Organic Blue'
                
            ],
            [
                'kode_produk' => 'MD27',
                'massa_jenis' => 0.961,
                'jenis_produk' => 8,
                'warna_cat' => 'Blue'
            ],
            [
                'kode_produk' => 'MD28',
                'massa_jenis' => 0.961,
                'jenis_produk' => 8,
                'warna_cat' => 'Fast Blue HS'
            ],
            [
                'kode_produk' => 'MD29',
                'massa_jenis' => 0.966,
                'jenis_produk' => 8,
                'warna_cat' => 'Light Blue'
            ],
            [
                'kode_produk' => 'MD30',
                'massa_jenis' => 0.949,
                'jenis_produk' => 8,
                'warna_cat' => 'Fast Green HS'
            ],
            [
                'kode_produk' => 'MD31',
                'massa_jenis' => 0.937,
                'jenis_produk' => 8,
                'warna_cat' => 'Fast Green LS'
            ],

            /**no 21 sampai 40*/

            [
                'kode_produk' => 'MD32',
                'massa_jenis' => 0.966,
                'jenis_produk' => 8,
                'warna_cat' => 'Green'
            ],
            [
                'kode_produk' => 'MD33',
                'massa_jenis' => 0.924,
                'jenis_produk' => 8,
                'warna_cat' => 'Green Gold'
            ],
            [
                'kode_produk' => 'MD4',
                'massa_jenis' => 0.961,
                'jenis_produk' => 8,
                'warna_cat' => 'Flop Control Agent'
            ],
            [
                'kode_produk' => 'MD41',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Yellow'
            ],
            [
                'kode_produk' => 'MD43',
                'massa_jenis' => 0.967,
                'jenis_produk' => 8,
                'warna_cat' => 'Bright Yellow'
            ],
            [
                'kode_produk' => 'MD45',
                'massa_jenis' => 0.941,
                'jenis_produk' => 8,
                'warna_cat' => 'Transparent Yellow'
            ],
            [
                'kode_produk' => 'MD46',
                'massa_jenis' => 0.964,
                'jenis_produk' => 8,
                'warna_cat' => 'Yellow Orange'
            ],
            [
                'kode_produk' => 'MD50',
                'massa_jenis' => 0.955,
                'jenis_produk' => 8,
                'warna_cat' => 'Brilliant Red'
            ],
            [
                'kode_produk' => 'MD53',
                'massa_jenis' => 0.971,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Orange'
            ],
            [
                'kode_produk' => 'MD55',
                'massa_jenis' => 0.954,
                'jenis_produk' => 8,
                'warna_cat' => 'Light Red'
            ],
            [
                'kode_produk' => 'MD62',
                'massa_jenis' => 0.943,
                'jenis_produk' => 8,
                'warna_cat' => 'Transparent Red'
            ],
            [
                'kode_produk' => 'MD64',
                'massa_jenis' => 0.949,
                'jenis_produk' => 8,
                'warna_cat' => 'Magenta'
            ],
            [
                'kode_produk' => 'MD66',
                'massa_jenis' => 0.955,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Violet'
            ],
            [
                'kode_produk' => 'MD70',
                'massa_jenis' => 0.931,
                'jenis_produk' => 8,
                'warna_cat' => 'Fast Blue LS'
            ],
            [
                'kode_produk' => 'MD72',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Pearl'
            ],
            [
                'kode_produk' => 'MD73',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Sterling Silver Pearl'
            ],
            [
                'kode_produk' => 'MD74',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Rutile Blue Pearl'
            ],
            [
                'kode_produk' => 'MD75',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Rutile Green Pearl'
            ],
            [
                'kode_produk' => 'MD76',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Rutile Platinum Gold Pearl'
            ],
            [
                'kode_produk' => 'MD77',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Brown Pearl'
            ],

                /**no 41 sampai 60*/
            [
                'kode_produk' => 'MD78',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Alumunium Gold'
            ],
            [
                'kode_produk' => 'MD79',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Rutile Lilac Pearl'
            ],
            [
                'kode_produk' => 'MD721',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Satin Pearl'
            ],
            [
                'kode_produk' => 'MD724',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Rutile Red Pearl'
            ],
            [
                'kode_produk' => 'MD725',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Radiant Red EFX'
            ],
            [
                'kode_produk' => 'MD728',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Green Pearl'
            ],
            [
                'kode_produk' => 'MD731',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Rutile Fine Satin Pearl'
            ],
            [
                'kode_produk' => 'MD732',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Medium White Pearl'
            ],
            [
                'kode_produk' => 'MD735',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Crystal Silver EFX'
            ],
            [
                'kode_produk' => 'MD741',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Fine Satin Blue Pearl'
            ],
            [
                'kode_produk' => 'MD745',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Crystal Blue EFX'
            ],
            [
                'kode_produk' => 'MD755',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Stelar Green EFX'
            ],
            [
                'kode_produk' => 'MD756',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Blue Green Pearl'
            ],
            [
                'kode_produk' => 'MD765',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Sunbeam Gold EFX'
            ],
            [
                'kode_produk' => 'MD785',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Fireside Copper EFX'
            ],
            [
                'kode_produk' => 'MD793',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => ''
            ],
            [
                'kode_produk' => 'MD795',
                'massa_jenis' => 0.947,
                'jenis_produk' => 8,
                'warna_cat' => 'Crystal Lilac Pearl'
            ],
            [
                'kode_produk' => 'MD81',
                'massa_jenis' => 1.010,
                'jenis_produk' => 8,
                'warna_cat' => 'Yellow Oxide HS'
            ],
            [
                'kode_produk' => 'MD82',
                'massa_jenis' => 0.969,
                'jenis_produk' => 8,
                'warna_cat' => 'Yellow Oxide LS'
            ],
            [
                'kode_produk' => 'MD84',
                'massa_jenis' => 0.962,
                'jenis_produk' => 8,
                'warna_cat' => 'Red Oxide LS'
            ],

            /**no 61 sampai 70*/

            [
                'kode_produk' => 'MD85',
                'massa_jenis' => 0.962,
                'jenis_produk' => 8,
                'warna_cat' => 'Transparent Maroon'
            ],
            [
                'kode_produk' => 'MD90',
                'massa_jenis' => 1.025,
                'jenis_produk' => 8,
                'warna_cat' => 'Transoxide Yellow'
            ],
            [
                'kode_produk' => 'MD91',
                'massa_jenis' => 1.015,
                'jenis_produk' => 8,
                'warna_cat' => 'Transoxide Red'
            ],
            [
                'kode_produk' => 'MD93',
                'massa_jenis' => 0.936,
                'jenis_produk' => 8,
                'warna_cat' => 'Transoxide Brown'
            ],
            [
                'kode_produk' => 'MD94',
                'massa_jenis' => 0.965,
                'jenis_produk' => 8,
                'warna_cat' => 'Extra Coarse Alumunium'
            ],
            [
                'kode_produk' => 'MD95',
                'massa_jenis' => 0.960,
                'jenis_produk' => 8,
                'warna_cat' => 'Bright Coarse Alumunium'
            ],
            [
                'kode_produk' => 'MD97',
                'massa_jenis' => 0.938,
                'jenis_produk' => 8,
                'warna_cat' => 'Fine Extra Bright Alumunium'
            ],
            [
                'kode_produk' => 'MD98',
                'massa_jenis' => 0.940,
                'jenis_produk' => 8,
                'warna_cat' => 'Medium Fine Bright Alumunium'
            ],
            [
                'kode_produk' => 'MD150',
                'massa_jenis' => 0.900,
                'jenis_produk' => 8,
                'warna_cat' => ''
            ],
            [
                'kode_produk' => 'MD160',
                'massa_jenis' => 0.900,
                'jenis_produk' => 8,
                'warna_cat' => ''
            ],

             /**tambahan yang ga ada di list density*/

            [
                'kode_produk' => 'MD86',
                'massa_jenis' => 0.962,
                'jenis_produk' => 8,
                'warna_cat' => 'Opaque Red'
            ],
            [
                'kode_produk' => 'MD51',
                'massa_jenis' => 0.971,
                'jenis_produk' => 8,
                'warna_cat' => 'Bright Orange'
            ],
            /**Tambahan dari PDF All BJ */
            [
                'kode_produk' => 'MD9',
                'massa_jenis' => 0.918,
                'jenis_produk' => 8,
                'warna_cat' => 'Super Jet Black'
            ],
            [
                'kode_produk' => 'MD42',
                'massa_jenis' => 1.142,
                'jenis_produk' => 8,
                'warna_cat' => 'Light Yellow'
            ],
            [
                'kode_produk' => 'MD44',
                'massa_jenis' => 0,
                'jenis_produk' => 8,
                'warna_cat' => 'Medium Yellow'
            ],

             /**produk auxiliary*/
             /**epoxy primer E58*/
            [
                'kode_produk' => 'E58',
                'massa_jenis' => 1.652,
                'jenis_produk' => 3,
            ],
            [
                'kode_produk' => 'Hardener E58',
                'massa_jenis' => 0.880,
                'jenis_produk' => 10,
            ],
            [
                'kode_produk' => 'Thinner E58',
                'massa_jenis' => 0.866,
                'jenis_produk' => 7,
            ],

            /**Surfacer6116 dll*/
            [
                'kode_produk' => 'Surfacer6116 Cs1',
                'massa_jenis' => 1.620,
                'jenis_produk' => 5,
            ],
            [
                'kode_produk' => 'Surfacer6116 Cs2',
                'massa_jenis' => 1.562,
                'jenis_produk' => 5,
            ],
            [
                'kode_produk' => 'Surfacer6116 Cs3',
                'massa_jenis' => 1.482,
                'jenis_produk' => 5,
            ],
            [
                'kode_produk' => 'Hardener 6116',
                'massa_jenis' => 0.830,
                'jenis_produk' => 10,
            ],
            [
                'kode_produk' => 'Thinner 6116',
                'massa_jenis' => 0.815,
                'jenis_produk' => 7,
            ],
            [
                'kode_produk' => 'NS Reducer',
                'massa_jenis' => 0.815,
                'jenis_produk' => 7,
            ],

            /**clearcoat 1200*/
            [
                'kode_produk' => 'Clear 1200',
                'massa_jenis' => 0.870,
                'jenis_produk' => 9,
            ],
            [
                'kode_produk' => 'Hardener 1200',
                'massa_jenis' => 0.846,
                'jenis_produk' => 10,
            ],
            [
                'kode_produk' => 'Thinner 1200',
                'massa_jenis' => 0.866,
                'jenis_produk' => 7,
            ],

            /**clearcoat 2850*/
            [
                'kode_produk' => 'Clear 2850',
                'massa_jenis' => 0.980,
                'jenis_produk' => 9,
            ],
            [
                'kode_produk' => 'Hardener 2850',
                'massa_jenis' => 1,
                'jenis_produk' => 10,
            ],
            [
                'kode_produk' => 'Thinner 2850',
                'massa_jenis' => 0.867,
                'jenis_produk' => 7,
            ],

            /**clearcoat 3888*/
            [
                'kode_produk' => 'Clear 3888',
                'massa_jenis' => 0.978,
                'jenis_produk' => 9,
            ],
            [
                'kode_produk' => 'Hardener 3888',
                'massa_jenis' => 1.058,
                'jenis_produk' => 10,
            ],
            [
                'kode_produk' => 'Thinner 3888',
                'massa_jenis' => 0.816,
                'jenis_produk' => 7,
            ],
        ];

        foreach ($produk as $p) {
            Produk::create($p);
        } 
    }
}
