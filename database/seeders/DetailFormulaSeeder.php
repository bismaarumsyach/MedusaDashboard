<?php

namespace Database\Seeders;

use App\Models\DetailFormula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailFormulaSeeder extends Seeder
{
    /**total ada 159 formula awal
     * 1-5
     */
    public function run(): void
    {
        $detailformula = [
            /**formula ke 1 */
            [
                'idformula' => '1',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1105.1,
            ],
            [
                'idformula' => '1',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 34.4,
            ],
            [
                'idformula' => '1',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 17.4,
            ],
            [
                'idformula' => '1',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 0.6,
            ],
            [
                'idformula' => '1',
                'kode_produk' => 'MD31',
                'idcoat' => null,
                'jumlahdlmgr' => 0.3,
            ],
            [
                'idformula' => '1',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 0.3,
            ],
         
            /**formula ke 2 */
            [
                'idformula' => '2',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 817.7,
            ],
            [
                'idformula' => '2',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 67.6,
            ],
            [
                'idformula' => '2',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 30.0,
            ],
            [
                'idformula' => '2',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 5.2,
            ],
            [
                'idformula' => '2',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 4.7,
            ],
            [
                'idformula' => '2',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 3 */
            [
                'idformula' => '3',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 361.0,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 194.8,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 190.0,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD728',
                'idcoat' => null,
                'jumlahdlmgr' => 82.7,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 36.1,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 23.8,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 1.9,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 44.5,
            ],
            [
                'idformula' => '3',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 22.3,
            ],

            /**formula ke 4 */
            [
                'idformula' => '4',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 615.4,
            ],
            [
                'idformula' => '4',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 115.5,
            ],
            [
                'idformula' => '4',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 57.6,
            ],
            [
                'idformula' => '4',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 46.1,
            ],
            [
                'idformula' => '4',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 27.6,
            ],
            [
                'idformula' => '4',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],
            [
                'idformula' => '4',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],

            /**formula ke 5 */
            [
                'idformula' => '5',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 582.2,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 115.5,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 83.2,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 55.4,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 21.3,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 4.6,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '5',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],


            /**formula ke 6 */
            [
                'idformula' => '6',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 378.1,
            ],
            [
                'idformula' => '6',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 286.0,
            ],
            [
                'idformula' => '6',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 242.4,
            ],
            [
                'idformula' => '6',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 38.8,
            ],
            [
                'idformula' => '6',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 8.7,
            ],
            [
                'idformula' => '6',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 5.8,
            ],

            /**formula ke 7 */
            [
                'idformula' => '7',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 443.2,
            ],
            [
                'idformula' => '7',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 122.3,
            ],
            [
                'idformula' => '7',
                'kode_produk' => 'MD745',
                'idcoat' => null,
                'jumlahdlmgr' => 128.4,
            ],
            [
                'idformula' => '7',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 110.3,
            ],
            [
                'idformula' => '7',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 92.3,
            ],
            [
                'idformula' => '7',
                'kode_produk' => 'MD29',
                'idcoat' => null,
                'jumlahdlmgr' => 25.1,
            ],
            [
                'idformula' => '7',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 35.1,
            ],

            /**formula ke 8 */
            [
                'idformula' => '8',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 546.8,
            ],
            [
                'idformula' => '8',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 377.8,
            ],
            [
                'idformula' => '8',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 34.8,
            ],


            /**formula ke 9 */
            [
                'idformula' => '9',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 581.5,
            ],
            [
                'idformula' => '9',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 348.9,
            ],
            [
                'idformula' => '9',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 27.9,
            ],

            /**formula ke 10 */
            [
                'idformula' => '10',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 535.0,
            ],
            [
                'idformula' => '10',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 407.7,
            ],
            [
                'idformula' => '10',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 12.5,
            ],

            /**formula ke 11 */
            [
                'idformula' => '11',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 601.5,
            ],
            [
                'idformula' => '11',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 253.7,
            ],
            [
                'idformula' => '11',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 97.3,
            ],

            /**formula ke 12 */
            [
                'idformula' => '12',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 661.7,
            ],
            [
                'idformula' => '12',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 244.3,
            ],
            [
                'idformula' => '12',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 30.9,
            ],
            [
                'idformula' => '12',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 18.6,
            ],

            /**formula ke 13 */
            [
                'idformula' => '13',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 889.1,
            ],
            [
                'idformula' => '13',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 40.5,
            ],
            [
                'idformula' => '13',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 15.9,
            ],
            [
                'idformula' => '13',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 12.2,
            ],

             /**formula ke 14 */
             [
                'idformula' => '14',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 329.0,
            ],
            [
                'idformula' => '14',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 328.1,
            ],
            [
                'idformula' => '14',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 181.0,
            ],
            [
                'idformula' => '14',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 81.8,
            ],
            [
                'idformula' => '14',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 33.1,
            ],

            /**formula ke 15 */
            [
                'idformula' => '15',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 306.3,
            ],
            [
                'idformula' => '15',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 258.4,
            ],
            [
                'idformula' => '15',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 162.7,
            ],
            [
                'idformula' => '15',
                'kode_produk' => 'MD77',
                'idcoat' => null,
                'jumlahdlmgr' => 162.7,
            ],
            [
                'idformula' => '15',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 28.7,
            ],
            [
                'idformula' => '15',
                'kode_produk' => 'MD86',
                'idcoat' => null,
                'jumlahdlmgr' => 19.1,
            ],
            [
                'idformula' => '15',
                'kode_produk' => 'MD10',
                'idcoat' => null,
                'jumlahdlmgr' => 14.4,
            ],

             /**formula ke 16 */
             [
                'idformula' => '16',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 492.5,
            ],
            [
                'idformula' => '16',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 164.2,
            ],
            [
                'idformula' => '16',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 135.9,
            ],
            [
                'idformula' => '16',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 94.3,
            ],
            [
                'idformula' => '16',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 37.7,
            ],
            [
                'idformula' => '16',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 9.4,
            ],

             /**formula ke 17 */
             [
                'idformula' => '17',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 481.4,
            ],
            [
                'idformula' => '17',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 244.7,
            ],
            [
                'idformula' => '17',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 57.8,
            ],
            [
                'idformula' => '17',
                'kode_produk' => 'MD725',
                'idcoat' => null,
                'jumlahdlmgr' => 53.5,
            ],
            [
                'idformula' => '17',
                'kode_produk' => 'MD721',
                'idcoat' => null,
                'jumlahdlmgr' => 48.1,
            ],
            [
                'idformula' => '17',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 47.1,
            ],
            [
                'idformula' => '17',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 6.4,
            ],

            /**formula ke 18 */
            [
                'idformula' => '18',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 284.1,
            ],
            [
                'idformula' => '18',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 263.0,
            ],
            [
                'idformula' => '18',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 263.0,
            ],
            [
                'idformula' => '18',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 73.7,
            ],
            [
                'idformula' => '18',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 31.6,
            ],
            [
                'idformula' => '18',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 31.6,
            ],
            [
                'idformula' => '18',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 9.5,
            ],

            /**formula ke 19 */
            [
                'idformula' => '19',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 640.3,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 86.4,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 73.3,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 67.3,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 39.4,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 11.5,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 11.5,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 6.0,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1.6,
            ],
            [
                'idformula' => '19',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 0.5,
            ],

            /**formula ke 20 */
            [
                'idformula' => '20',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 344.4,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 270.0,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 84.0,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 79.8,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 76.2,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 55.8,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 16.8,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 12.6,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 4.2,
            ],
            [
                'idformula' => '20',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 2.1,
            ],

            /**formula ke 21 */
            [
                'idformula' => '21',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 529.3,
            ],
            [
                'idformula' => '21',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 372.7,
            ],
            [
                'idformula' => '21',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 30.5,
            ],
            [
                'idformula' => '21',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 25.4,
            ],

            /**formula ke 22 */
            [
                'idformula' => '22',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 724.1,
            ],
            [
                'idformula' => '22',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 226.6,
            ],
            [
                'idformula' => '22',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 4.7,
            ],

            /**formula ke 23 */
            [
                'idformula' => '23',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 606.9,
            ],
            [
                'idformula' => '23',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 220.9,
            ],
            [
                'idformula' => '23',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 63.5,
            ],
            [
                'idformula' => '23',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 47.9,
            ],
            [
                'idformula' => '23',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 18.4,
            ],

            /**formula ke 24 */
            [
                'idformula' => '24',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 413.1,
            ],
            [
                'idformula' => '24',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 400.9,
            ],
            [
                'idformula' => '24',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 97.6,
            ],
            [
                'idformula' => '24',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 33.7,
            ],
            [
                'idformula' => '24',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 6.8,
            ],
            [
                'idformula' => '24',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 3.3,
            ],
            

            /**formula ke 25 */
            [
                'idformula' => '25',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 589.5,
            ],
            [
                'idformula' => '25',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 196.5,
            ],
            [
                'idformula' => '25',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 121.8,
            ],
            [
                'idformula' => '25',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 32.8,
            ],
            [
                'idformula' => '25',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 13.4,
            ],
            [
                'idformula' => '25',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 26 */
            [
                'idformula' => '26',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 590.1,
            ],
            [
                'idformula' => '26',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 196.7,
            ],
            [
                'idformula' => '26',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 121.9,
            ],
            [
                'idformula' => '26',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 32.8,
            ],
            [
                'idformula' => '26',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 8.5,
            ],
            [
                'idformula' => '26',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 6.6,
            ],
            
            /**formula ke 27 */
            [
                'idformula' => '27',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 580.1,
            ],
            [
                'idformula' => '27',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 193.4,
            ],
            [
                'idformula' => '27',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 123.4,
            ],
            [
                'idformula' => '27',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 32.2,
            ],
            [
                'idformula' => '27',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 18.4,
            ],
            [
                'idformula' => '27',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 8.4,
            ],


            /**formula ke 28 */
            [
                'idformula' => '28',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 585.8,
            ],
            [
                'idformula' => '28',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 195.3,
            ],
            [
                'idformula' => '28',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 121.1,
            ],
            [
                'idformula' => '28',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 32.5,
            ],
            [
                'idformula' => '28',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 13.0,
            ],
            [
                'idformula' => '28',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 8.3,
            ],

            /**formula ke 29 */
            [
                'idformula' => '29',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 738.1,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 60.0,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 30.8,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 17.2,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 16.9,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 3.5,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '29',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 30 */
            [
                'idformula' => '30',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 772.5,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 37.4,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 18.3,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 15.6,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 10.3,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 7.3,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],
            [
                'idformula' => '30',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],


            /**formula ke 31 */
            [
                'idformula' => '31',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 426.5,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 11.2,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 11.2,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 5.6,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 5.1,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 3.4,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1.1,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 232.3,
            ],
            [
                'idformula' => '31',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 232.3,
            ],

            /**formula ke 32 */
            [
                'idformula' => '32',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 684.8,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 160.5,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 6.5,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 6.5,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 3.2,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 3.0,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD31',
                'idcoat' => null,
                'jumlahdlmgr' => 1.6,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '32',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],

            /**formula ke 33 */
            [
                'idformula' => '33',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 343.0,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 187.1,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 110.7,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 99.6,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 85.4,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 47.4,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 3.2,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '33',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 34 */
            [
                'idformula' => '34',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 330.1,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 294.8,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 136.4,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 67.4,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 18.5,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 16.8,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 12.6,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '34',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 35 */
            [
                'idformula' => '35',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 278.0,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 260.2,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 156.0,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 112.0,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 71.8,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 34.8,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 4.6,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 4.6,
            ],
            [
                'idformula' => '35',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 22.9,
            ],

            /**formula ke 36 */
            [
                'idformula' => '36',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 296.0,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 167.5,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD735',
                'idcoat' => null,
                'jumlahdlmgr' => 137.1,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 111.4,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 101.3,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 28.0,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 21.0,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 20.3,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 44.2,
            ],
            [
                'idformula' => '36',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 37 */
            [
                'idformula' => '37',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 441.7,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 294.5,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 83.4,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 42.2,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 29.4,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 19.1,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 16.7,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 9.8,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 8.8,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 5.9,
            ],
            [
                'idformula' => '37',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 3.9,
            ],

            /**formula ke 38 */
            [
                'idformula' => '38',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 697.7,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 60.3,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 60.3,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 39.9,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD31',
                'idcoat' => null,
                'jumlahdlmgr' => 4.4,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 2.7,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '38',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            
            /**formula ke 39 */
            [
                'idformula' => '39',
                'kode_produk' => 'MD97',
                'idcoat' => null,
                'jumlahdlmgr' => 389.0,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 176.4,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 170.7,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 80.3,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 29.8,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 17.0,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 1.6,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 0.8,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '39',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 40 */
            [
                'idformula' => '40',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1020.8,
            ],
            [
                'idformula' => '40',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 73.0,
            ],
            [
                'idformula' => '40',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 48.8,
            ],

            /**formula ke 41 */
            [
                'idformula' => '41',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1008.9,
            ],
            [
                'idformula' => '41',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 82.3,
            ],
            [
                'idformula' => '41',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 49.4,
            ],

            /**formula ke 42 */
            [
                'idformula' => '42',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1137.5,
            ],
            [
                'idformula' => '42',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 14.4,
            ],
            [
                'idformula' => '42',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 13.9,
            ],

            /**formula ke 43 */
            [
                'idformula' => '43',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1061.5,
            ],
            [
                'idformula' => '43',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 76.9,
            ],
            [
                'idformula' => '43',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 14.2,
            ],

            /**formula ke 44 */
            [
                'idformula' => '44',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 993.4,
            ],
            [
                'idformula' => '44',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 119.2,
            ],
            [
                'idformula' => '44',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 24.8,
            ],
            [
                'idformula' => '44',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 45 */
            [
                'idformula' => '45',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1034.1,
            ],
            [
                'idformula' => '45',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 76.3,
            ],
            [
                'idformula' => '45',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 34.0,
            ],
            [
                'idformula' => '45',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 1.5,
            ],

            /**formula ke 46 */
            [
                'idformula' => '46',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1004.1,
            ],
            [
                'idformula' => '46',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 99.1,
            ],
            [
                'idformula' => '46',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 35.4,
            ],
            [
                'idformula' => '46',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 47 */
            [
                'idformula' => '47',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1046.7,
            ],
            [
                'idformula' => '47',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 94.4,
            ],
            [
                'idformula' => '47',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 6.8,
            ],
            [
                'idformula' => '47',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 2.1,
            ],

            /**formula ke 48 */
            [
                'idformula' => '48',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1001.7,
            ],
            [
                'idformula' => '48',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 120.4,
            ],
            [
                'idformula' => '48',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 17.2,
            ],
            [
                'idformula' => '48',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 49 */
            [
                'idformula' => '49',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1043.3,
            ],
            [
                'idformula' => '49',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 95.7,
            ],
            [
                'idformula' => '49',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 6.9,
            ],
            [
                'idformula' => '49',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 3.5,
            ],

            /**formula ke 50 */
            [
                'idformula' => '50',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1001.9,
            ],
            [
                'idformula' => '50',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 85.3,
            ],
            [
                'idformula' => '50',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 45.6,
            ],
            [
                'idformula' => '50',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 1.7,
            ],
            [
                'idformula' => '50',
                'kode_produk' => 'MD41',
                'idcoat' => null,
                'jumlahdlmgr' => 1.7,
            ],

            /**formula ke 51 */
            [
                'idformula' => '51',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 623.1,
            ],
            [
                'idformula' => '51',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 240.0,
            ],
            [
                'idformula' => '51',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 61.0,
            ],
            [
                'idformula' => '51',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 10.0,
            ],
            [
                'idformula' => '51',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 1.0,
            ],

            /**formula ke 52 */
            [
                'idformula' => '52',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 709.6,
            ],
            [
                'idformula' => '52',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 145.7,
            ],
            [
                'idformula' => '52',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 60.7,
            ],
            [
                'idformula' => '52',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 24.2,
            ],
            [
                'idformula' => '52',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 7.8,
            ],

            /**formula ke 53 */
            [
                'idformula' => '53',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 559.3,
            ],
            [
                'idformula' => '53',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 325.2,
            ],
            [
                'idformula' => '53',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 36.7,
            ],
            [
                'idformula' => '53',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 13.1,
            ],
            [
                'idformula' => '53',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 3.5,
            ],

            /**formula ke 54 */
            [
                'idformula' => '54',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 635.7,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 75.2,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 74.4,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 73.5,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 25.1,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 9.3,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 5.1,
            ],
            [
                'idformula' => '54',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 44.9,
            ],

            /**formula ke 55 */
            [
                'idformula' => '55',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 722.7,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 123.9,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 11.4,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD93',
                'idcoat' => null,
                'jumlahdlmgr' => 10.7,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 7.3,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 6.3,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 1.1,
            ],
            [
                'idformula' => '55',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 44.2,
            ],

            /**formula ke 56 */
            [
                'idformula' => '56',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 793.8,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 89.0,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 18.5,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 16.0,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 4.8,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 3.7,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 1.2,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 0.7,
            ],
            [
                'idformula' => '56',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 0.5,
            ],

            /**formula ke 57 */
            [
                'idformula' => '57',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 882.2,
            ],
            [
                'idformula' => '57',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 67.5,
            ],

            /**formula ke 58 */
            [
                'idformula' => '58',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 920.0,
            ],
            [
                'idformula' => '58',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 59 */
            [
                'idformula' => '59',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 873.7,
            ],
            [
                'idformula' => '59',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 34.1,
            ],
            [
                'idformula' => '59',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 16.7,
            ],

            /**formula ke 60 */
            [
                'idformula' => '60',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 597.2,
            ],
            [
                'idformula' => '60',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 298.6,
            ],
            [
                'idformula' => '60',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 45.1,
            ],

            /**formula ke 61 */
            [
                'idformula' => '61',
                'kode_produk' => 'MD41',
                'idcoat' => null,
                'jumlahdlmgr' => 624.0,
            ],
            [
                'idformula' => '61',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 129.6,
            ],
            [
                'idformula' => '61',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 129.6,
            ],
            [
                'idformula' => '61',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 60.5,
            ],
            [
                'idformula' => '61',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 38.4,
            ],

            /**formula ke 62 */
            [
                'idformula' => '62',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 682.6,
            ],
            [
                'idformula' => '62',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 147.5,
            ],
            [
                'idformula' => '62',
                'kode_produk' => 'MD86',
                'idcoat' => null,
                'jumlahdlmgr' => 111.8,
            ],
            [
                'idformula' => '62',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 17.4,
            ],

            /**formula ke 63 */
            [
                'idformula' => '63',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 354.0,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 214.2,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 63.3,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 59.8,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 57.9,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 56.4,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 31.7,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 25.9,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 10.8,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.7,
            ],
            [
                'idformula' => '63',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 64 */
            [
                'idformula' => '64',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1095.3,
            ],
            [
                'idformula' => '64',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 36.8,
            ],
            [
                'idformula' => '64',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 25.0,
            ],

            /**formula ke 65 */
            [
                'idformula' => '65',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 487.9,
            ],
            [
                'idformula' => '65',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 295.2,
            ],
            [
                'idformula' => '65',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 49.2,
            ],
            [
                'idformula' => '65',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 12.0,
            ],
            [
                'idformula' => '65',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 11.8,
            ],
            [
                'idformula' => '65',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 42.9,
            ],
            [
                'idformula' => '65',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 42.9,
            ],

            /**formula ke 66 */
            [
                'idformula' => '66',
                'kode_produk' => 'MD1',
                'idcoat' => '1',
                'jumlahdlmgr' => 1106,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD7',
                'idcoat' => '1',
                'jumlahdlmgr' => 27.1,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD82',
                'idcoat' => '1',
                'jumlahdlmgr' => 19.7,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD43',
                'idcoat' => '1',
                'jumlahdlmgr' => 3.4,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD70',
                'idcoat' => '1',
                'jumlahdlmgr' => 2.3,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD4',
                'idcoat' => '2',
                'jumlahdlmgr' => 138.5,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD73',
                'idcoat' => '2',
                'jumlahdlmgr' => 115.8,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD732',
                'idcoat' => '2',
                'jumlahdlmgr' => 65.4,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD735',
                'idcoat' => '2',
                'jumlahdlmgr' => 65.1,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD150',
                'idcoat' => '2',
                'jumlahdlmgr' => 207.6,
            ],
            [
                'idformula' => '66',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 330.9,
            ],

            /**formula ke 67 */
            [
                'idformula' => '67',
                'kode_produk' => 'MD1',
                'idcoat' => '1',
                'jumlahdlmgr' => 1101.3,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD7',
                'idcoat' => '1',
                'jumlahdlmgr' => 32.3,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD82',
                'idcoat' => '1',
                'jumlahdlmgr' => 22.5,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD70',
                'idcoat' => '1',
                'jumlahdlmgr' => 1.6,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD73',
                'idcoat' => '2',
                'jumlahdlmgr' => 163.2,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD732',
                'idcoat' => '2',
                'jumlahdlmgr' => 86.5,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD735',
                'idcoat' => '2',
                'jumlahdlmgr' => 56.4,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD4',
                'idcoat' => '2',
                'jumlahdlmgr' => 30.7,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD150',
                'idcoat' => '2',
                'jumlahdlmgr' => 182.3,
            ],
            [
                'idformula' => '67',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 401.3,
            ],

            /**formula ke 68 */
            [
                'idformula' => '68',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 402.1,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 148.8,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 128.7,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 69.5,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 62.0,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 40.2,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 14.3,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 4.4,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],
            [
                'idformula' => '68',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],


            /**formula ke 69 */
            [
                'idformula' => '69',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 348.0,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 196.7,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 106.7,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 90.1,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 51.6,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 48.1,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 33.2,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.7,
            ],
            [
                'idformula' => '69',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 70 */
            [
                'idformula' => '70',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 364.2,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 124.9,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 119.1,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 80.3,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 76.9,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 62.5,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 36.5,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 7.7,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '70',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 71 */
            [
                'idformula' => '71',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 358.5,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 205.3,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 93.9,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 82.1,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 50.8,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 50.8,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 32.6,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.7,
            ],
            [
                'idformula' => '71',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 72 */
            [
                'idformula' => '72',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 576.0,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 187.6,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 50.0,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 15.6,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 11.2,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 9.4,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 5.5,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 5.2,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 3.9,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 2.3,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '72',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],

            /**formula ke 73 */
            [
                'idformula' => '73',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 499.0,
            ],
            [
                'idformula' => '73',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 444.2,
            ],
            [
                'idformula' => '73',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 11.1,
            ],

            /**formula ke 74 */
            [
                'idformula' => '74',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 764.1,
            ],
            [
                'idformula' => '74',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 184.8,
            ],
            [
                'idformula' => '74',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 7.8,
            ],

            /**formula ke 75 */
            [
                'idformula' => '75',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 446.8,
            ],
            [
                'idformula' => '75',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 386.6,
            ],
            [
                'idformula' => '75',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 66.3,
            ],
            [
                'idformula' => '75',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 51.3,
            ],

            /**formula ke 76 */
            [
                'idformula' => '76',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 748.5,
            ],
            [
                'idformula' => '76',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 136.8,
            ],
            [
                'idformula' => '76',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 90.3,
            ],
            [
                'idformula' => '76',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],
            [
                'idformula' => '76',
                'kode_produk' => 'MD30',
                'idcoat' => null,
                'jumlahdlmgr' => 1.4,
            ],

            /**formula ke 77 */
            [
                'idformula' => '77',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 710.9,
            ],
            [
                'idformula' => '77',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 80.0,
            ],
            [
                'idformula' => '77',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 73.9,
            ],
            [
                'idformula' => '77',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 38.1,
            ],
            [
                'idformula' => '77',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 11.6,
            ],
            [
                'idformula' => '77',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 10.2,
            ],
            [
                'idformula' => '77',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 6.8,
            ],

            /**formula ke 78 */
            [
                'idformula' => '78',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1106.5,
            ],
            [
                'idformula' => '78',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 36.7,
            ],
            [
                'idformula' => '78',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 12.0,
            ],
            [
                'idformula' => '78',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 3.1,
            ],

            /**formula ke 79 */
            [
                'idformula' => '79',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 432.1,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD732',
                'idcoat' => null,
                'jumlahdlmgr' => 386.1,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 31.0,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 9.0,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 7.0,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 1.0,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '79',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],

            /**formula ke 80 */
            [
                'idformula' => '80',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 463.3,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 169.4,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 102.7,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 49.7,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 44.8,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 39.8,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '80',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.7,
            ],

            /**formula ke 81 */
            [
                'idformula' => '81',
                'kode_produk' => 'MD724',
                'idcoat' => null,
                'jumlahdlmgr' => 274.0,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 219.2,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 133.7,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 109.1,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 53.8,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 22.0,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 16.9,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 12.8,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 12.3,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 10.2,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],
            [
                'idformula' => '81',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],

            /**formula ke 82 */
            [
                'idformula' => '82',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 311.9,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 249.2,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 221.2,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD725',
                'idcoat' => null,
                'jumlahdlmgr' => 65.0,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 38.9,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD765',
                'idcoat' => null,
                'jumlahdlmgr' => 24.1,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 21.0,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 9.0,
            ],
            [
                'idformula' => '82',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 4.8,
            ],

            /**formula ke 83 */
            [
                'idformula' => '83',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 352.6,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 229.8,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 174.1,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 44.3,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 44.3,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD765',
                'idcoat' => null,
                'jumlahdlmgr' => 34.3,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD725',
                'idcoat' => null,
                'jumlahdlmgr' => 28.8,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 24.9,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 8.5,
            ],
            [
                'idformula' => '83',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 6.5,
            ],

            /**formula ke 84 */
            [
                'idformula' => '84',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1049.3,
            ],
            [
                'idformula' => '84',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 73.7,
            ],
            [
                'idformula' => '84',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 23.8,
            ],
            [
                'idformula' => '84',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 3.4,
            ],

            /**formula ke 85 */
            [
                'idformula' => '85',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1066.6,
            ],
            [
                'idformula' => '85',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 75.7,
            ],
            [
                'idformula' => '85',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 7.2,
            ],
            [
                'idformula' => '85',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 3.9,
            ],

            /**formula ke 86 */
            [
                'idformula' => '86',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 347.2,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 341.0,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD724',
                'idcoat' => null,
                'jumlahdlmgr' => 75.1,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 61.6,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 27.1,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 6.7,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 5.8,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],
            [
                'idformula' => '86',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],

            /**formula ke 87 */
            [
                'idformula' => '87',
                'kode_produk' => 'MD4',
                'idcoat' => '1',
                'jumlahdlmgr' => 254.6,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD95',
                'idcoat' => '1',
                'jumlahdlmgr' => 216.8,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD85',
                'idcoat' => '1',
                'jumlahdlmgr' => 189.0,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD62',
                'idcoat' => '1',
                'jumlahdlmgr' => 146.2,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD94',
                'idcoat' => '1',
                'jumlahdlmgr' => 80.7,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD150',
                'idcoat' => '1',
                'jumlahdlmgr' => 44.4,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD160',
                'idcoat' => '1',
                'jumlahdlmgr' => 22.2,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD85',
                'idcoat' => '2',
                'jumlahdlmgr' => 82.2,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD62',
                'idcoat' => '2',
                'jumlahdlmgr' => 21.1,
            ],
            [
                'idformula' => '87',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 802.9,
            ],

            /**formula ke 88 */
            [
                'idformula' => '88',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 315.8,
            ],
            [
                'idformula' => '88',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 255.7,
            ],
            [
                'idformula' => '88',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 224.3,
            ],
            [
                'idformula' => '88',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 80.1,
            ],
            [
                'idformula' => '88',
                'kode_produk' => 'MD77',
                'idcoat' => null,
                'jumlahdlmgr' => 79.4,
            ],

            /**formula ke 89 */
            [
                'idformula' => '89',
                'kode_produk' => 'MD1',
                'idcoat' => '1',
                'jumlahdlmgr' => 1006.1,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD7',
                'idcoat' => '1',
                'jumlahdlmgr' => 85.3,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD82',
                'idcoat' => '1',
                'jumlahdlmgr' => 38.8,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD5',
                'idcoat' => '1',
                'jumlahdlmgr' => 2.9,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD41',
                'idcoat' => '1',
                'jumlahdlmgr' => 2.9,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD84',
                'idcoat' => '1',
                'jumlahdlmgr' => 1.5,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD73',
                'idcoat' => '2',
                'jumlahdlmgr' => 172.7,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD4',
                'idcoat' => '2',
                'jumlahdlmgr' => 165.1,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD150',
                'idcoat' => '2',
                'jumlahdlmgr' => 145.0,
            ],
            [
                'idformula' => '89',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 438.5,
            ],

            /**formula ke 90 */
            [
                'idformula' => '90',
                'kode_produk' => 'MD1',
                'idcoat' => '1',
                'jumlahdlmgr' => 1035.1,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD7',
                'idcoat' => '1',
                'jumlahdlmgr' => 90.2,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD82',
                'idcoat' => '1',
                'jumlahdlmgr' => 13.1,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD43',
                'idcoat' => '1',
                'jumlahdlmgr' => 3.3,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD84',
                'idcoat' => '1',
                'jumlahdlmgr' => 0.7,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD735',
                'idcoat' => '2',
                'jumlahdlmgr' => 254.7,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD4',
                'idcoat' => '2',
                'jumlahdlmgr' => 140.9,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD150',
                'idcoat' => '2',
                'jumlahdlmgr' => 147.1,
            ],
            [
                'idformula' => '90',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 378.9,
            ],

            /**formula ke 91 */
            [
                'idformula' => '91',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 741.2,
            ],
            [
                'idformula' => '91',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 103.2,
            ],
            [
                'idformula' => '91',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 47.5,
            ],
            [
                'idformula' => '91',
                'kode_produk' => 'MD41',
                'idcoat' => null,
                'jumlahdlmgr' => 35.6,
            ],
            [
                'idformula' => '91',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 2.1,
            ],
            [
                'idformula' => '91',
                'kode_produk' => 'MD732',
                'idcoat' => null,
                'jumlahdlmgr' => 1.0,
            ],

            /**formula ke 92 */
            [
                'idformula' => '92',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 270.0,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 210.3,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 115.3,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 63.8,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD732',
                'idcoat' => null,
                'jumlahdlmgr' => 57.8,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 48.0,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD724',
                'idcoat' => null,
                'jumlahdlmgr' => 36.5,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 34.3,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 27.9,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 15.2,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '92',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 93 */
            [
                'idformula' => '93',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 460.4,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 177.8,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 135.7,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 100.5,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 38.7,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 15.5,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 8.6,
            ],
            [
                'idformula' => '93',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1.7,
            ],

            /**formula ke 94 */
            [
                'idformula' => '94',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 397.0,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 285.0,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 78.3,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 53.5,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 48.5,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 27.6,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 25.9,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 8.8,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 8.8,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 6.6,
            ],
            [
                'idformula' => '94',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 3.3,
            ],

            /**formula ke 95 */
            [
                'idformula' => '95',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 361.4,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 205.6,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 146.3,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 67.2,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 47.9,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 20.8,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 10.7,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 6.9,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 1.9,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5 ,
            ],
            [
                'idformula' => '95',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],

            /**formula ke 96 */
            [
                'idformula' => '96',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 253.8,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 242.3,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 120.0,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 80.8,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 57.7,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 57.7,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 34.6,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 24.2,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 3.2,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 2.5,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '96',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 97 */
            [
                'idformula' => '97',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 211.9,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 198.4,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 152.3,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 125.7,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 101.6,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 50.5,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD77',
                'idcoat' => null,
                'jumlahdlmgr' => 48.2,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 44.4,
            ],
            [
                'idformula' => '97',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 22.2,
            ],

            /**formula ke 98 */
            [
                'idformula' => '98',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 355.1,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 242.0,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD725',
                'idcoat' => null,
                'jumlahdlmgr' => 175.0,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 92.2,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 37.6,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 23.5,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 21.3,
            ],
            [
                'idformula' => '98',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 6.4,
            ],

            /**formula ke 99 */
            [
                'idformula' => '99',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 495.3,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 316.0,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 25.4,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 13.5,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 8.6,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 4.6,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 2.8,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '99',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 100 */
            [
                'idformula' => '100',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 496.2,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 107.8,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 104.0,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 83.7,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 60.2,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.7,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 10.1,
            ],
            [
                'idformula' => '100',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 7.0,
            ],

            /**formula ke 101 */
            [
                'idformula' => '101',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 382.3,
            ],
            [
                'idformula' => '101',
                'kode_produk' => 'MD735',
                'idcoat' => null,
                'jumlahdlmgr' => 271.0,
            ],
            [
                'idformula' => '101',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 192.7,
            ],
            [
                'idformula' => '101',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 17.2,
            ],
            [
                'idformula' => '101',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 7.8,
            ],
            [
                'idformula' => '101',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.6,
            ],
            [
                'idformula' => '101',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],
            
            /**formula ke 102 */
            [
                'idformula' => '102',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 278.6,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 237.0,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 222.3,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 70.7,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 22.1,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 15.8,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 12.9,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 8.8,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 7.9,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 1.8,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.9,
            ],
            [
                'idformula' => '102',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 22.0,
            ],

            /**formula ke 103 */
            [
                'idformula' => '103',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 325.7,
            ],
            [
                'idformula' => '103',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 304.3,
            ],
            [
                'idformula' => '103',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 112.8,
            ],
            [
                'idformula' => '103',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 75.6,
            ],
            [
                'idformula' => '103',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 70.6,
            ],
            [
                'idformula' => '103',
                'kode_produk' => 'MD765',
                'idcoat' => null,
                'jumlahdlmgr' => 56.2,
            ],


            /**formula ke 104 */
            [
                'idformula' => '104',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1130.3,
            ],
            [
                'idformula' => '104',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 22.6,
            ],
            [
                'idformula' => '104',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 11.3,
            ],

            /**formula ke 105 */
            [
                'idformula' => '105',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1085.7,
            ],
            [
                'idformula' => '105',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 41.8,
            ],
            [
                'idformula' => '105',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 27.8,
            ],

            /**formula ke 106 */
            [
                'idformula' => '106',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1106.4,
            ],
            [
                'idformula' => '106',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 27.3,
            ],
            [
                'idformula' => '106',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 25.3,
            ],

            /**formula ke 107 */
            [
                'idformula' => '107',
                'kode_produk' => 'MD1',
                'idcoat' => '1',
                'jumlahdlmgr' => 1051.3,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD82',
                'idcoat' => '1',
                'jumlahdlmgr' => 55.5,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD7',
                'idcoat' => '1',
                'jumlahdlmgr' => 41.6,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD735',
                'idcoat' => '2',
                'jumlahdlmgr' => 222.4,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD724',
                'idcoat' => '2',
                'jumlahdlmgr' => 144.0,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD4',
                'idcoat' => '2',
                'jumlahdlmgr' => 113.6,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD73',
                'idcoat' => '2',
                'jumlahdlmgr' => 49.9,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD150',
                'idcoat' => '2',
                'jumlahdlmgr' => 134.2,
            ],
            [
                'idformula' => '107',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 266.3,
            ],

            /**formula ke 108 */
            [
                'idformula' => '108',
                'kode_produk' => 'MD1',
                'idcoat' => '1',
                'jumlahdlmgr' => 1070.2,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD7',
                'idcoat' => '1',
                'jumlahdlmgr' => 63.1,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD82',
                'idcoat' => '1',
                'jumlahdlmgr' => 13.6,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD41',
                'idcoat' => '1',
                'jumlahdlmgr' => 3.3,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD735',
                'idcoat' => '2',
                'jumlahdlmgr' => 389.0,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD4',
                'idcoat' => '2',
                'jumlahdlmgr' => 205.3,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD73',
                'idcoat' => '2',
                'jumlahdlmgr' => 76.8,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD2',
                'idcoat' => '2',
                'jumlahdlmgr' => 10.9,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD150',
                'idcoat' => '2',
                'jumlahdlmgr' => 85.3,
            ],
            [
                'idformula' => '108',
                'kode_produk' => 'MD160',
                'idcoat' => '2',
                'jumlahdlmgr' => 170.5,
            ],

            /**formula ke 109 */
            [
                'idformula' => '109',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 411.5,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 211.4,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 122.0,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 90.2,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 18.2,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 5.8,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 5.5,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 1.7,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 0.3,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '109',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            
            /**formula ke 110 */
            [
                'idformula' => '110',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 387.8,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 234.0,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 119.6,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 76.5,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 18.6,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 9.6,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD31',
                'idcoat' => null,
                'jumlahdlmgr' => 8.1,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 8.1,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 4.3,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '110',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 111 */
            [
                'idformula' => '111',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 203.6,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 187.8,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD97',
                'idcoat' => null,
                'jumlahdlmgr' => 167.2,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 140.2,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 113.7,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 26.1,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 12.9,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 10.6,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],
            [
                'idformula' => '111',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],

            /**formula ke 112 */
            [
                'idformula' => '112',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 404.3,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 170.6,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 153.1,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 94.2,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 20.0,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 10.8,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 9.2,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1.6,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '112',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 113 */
            [
                'idformula' => '113',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 343.7,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 150.8,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 130.8,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 117.2,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 79.6,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 24.6,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 18.8,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 9.1,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '113',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 114 */
            [
                'idformula' => '114',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 305.4,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 160.9,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 149.0,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 110.5,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 89.3,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 22.5,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 20.8,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 17.6,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '114',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 115 */
            [
                'idformula' => '115',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 741.0,
            ],
            [
                'idformula' => '115',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 117.0,
            ],
            [
                'idformula' => '115',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 3.9,
            ],
            [
                'idformula' => '115',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],
            [
                'idformula' => '115',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],
            [
                'idformula' => '115',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 42.9,
            ],
            [
                'idformula' => '115',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 42.9,
            ],

            /**formula ke 116 */
            [
                'idformula' => '116',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 738.8,
            ],
            [
                'idformula' => '116',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 116.7,
            ],
            [
                'idformula' => '116',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 4.8,
            ],
            [
                'idformula' => '116',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 3.9,
            ],
            [
                'idformula' => '116',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 0.9,
            ],
            [
                'idformula' => '116',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '116',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 117 */
            [
                'idformula' => '117',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 729.4,
            ],
            [
                'idformula' => '117',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 115.2,
            ],
            [
                'idformula' => '117',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 13.1,
            ],
            [
                'idformula' => '117',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 3.8,
            ],
            [
                'idformula' => '117',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 3.4,
            ],
            [
                'idformula' => '117',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],
            [
                'idformula' => '117',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.2,
            ],

            /**formula ke 118 */
            [
                'idformula' => '118',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 535.2,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 228.8,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 52.8,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 26.5,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 12.3,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 6.2,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 3.5,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '118',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 119 */
            [
                'idformula' => '119',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 381.3,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD94',
                'idcoat' => null,
                'jumlahdlmgr' => 177.5,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 131.9,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 60.6,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 44.9,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 39.3,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 12.6,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 10.9,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 7.3,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '119',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],

            /**formula ke 120 */
            [
                'idformula' => '120',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 443.1,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 144.9,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 102.0,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 82.9,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 38.6,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD94',
                'idcoat' => null,
                'jumlahdlmgr' => 34.3,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 10.0,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 3.1,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 2.1,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 1.0,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],
            [
                'idformula' => '120',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],

            /**formula ke 121 */
            [
                'idformula' => '121',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 457.5,
            ],
            [
                'idformula' => '121',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 192.1,
            ],
            [
                'idformula' => '121',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 95.2,
            ],
            [
                'idformula' => '121',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 77.8,
            ],
            [
                'idformula' => '121',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 45.7,
            ],
            [
                'idformula' => '121',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.9,
            ],
            [
                'idformula' => '121',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 22.0,
            ],
            
            /**formula ke 122 */
            [
                'idformula' => '122',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 535.4,
            ],
            [
                'idformula' => '122',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 129.9,
            ],
            [
                'idformula' => '122',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 88.9,
            ],
            [
                'idformula' => '122',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 58.7,
            ],
            [
                'idformula' => '122',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 53.4,
            ],
            [
                'idformula' => '122',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '122',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.7,
            ],

            /**formula ke 123 */
            [
                'idformula' => '123',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 488.1,
            ],
            [
                'idformula' => '123',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 188.9,
            ],
            [
                'idformula' => '123',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 102.1,
            ],
            [
                'idformula' => '123',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 84.9,
            ],
            [
                'idformula' => '123',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 3.7,
            ],
            [
                'idformula' => '123',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '123',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.7,
            ],

            /**formula ke 124 */
            [
                'idformula' => '124',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 369.2,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 162.5,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 158.8,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 61.5,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 36.9,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 36.9,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 32.0,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 15.4,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.7,
            ],
            [
                'idformula' => '124',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 125 */
            [
                'idformula' => '125',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 412.8,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 120.6,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 88.8,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 82.8,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 60.9,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 48.9,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 45.7,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 8.8,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '125',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 126 */
            [
                'idformula' => '126',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 387.7,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 143.3,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 95.9,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 84.3,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 70.6,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 45.3,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 40.4,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 2.5,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '126',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.7,
            ],

            /**formula ke 127 */
            [
                'idformula' => '127',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 400.1,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 175.2,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 103.9,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 72.4,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 52.5,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 34.1,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 18.9,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 13.4,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '127',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 128 */
            [
                'idformula' => '128',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 353.6,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 200.2,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 90.6,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 80.1,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 72.4,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 41.0,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 32.4,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 2.9,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.7,
            ],
            [
                'idformula' => '128',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 129 */
            [
                'idformula' => '129',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 655.3,
            ],
            [
                'idformula' => '129',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 110.9,
            ],
            [
                'idformula' => '129',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 69.6,
            ],
            [
                'idformula' => '129',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 68.6,
            ],
            [
                'idformula' => '129',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 32.3,
            ],
            [
                'idformula' => '129',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 13.1,
            ],

            /**formula ke 130 */
            [
                'idformula' => '130',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 703.0,
            ],
            [
                'idformula' => '130',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 76.6,
            ],
            [
                'idformula' => '130',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 72.1,
            ],
            [
                'idformula' => '130',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 49.6,
            ],
            [
                'idformula' => '130',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 33.9,
            ],
            [
                'idformula' => '130',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 13.6,
            ],

            /**formula ke 131 */
            [
                'idformula' => '131',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 367.2,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 167.8,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 141.8,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 76.6,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 76.6,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD30',
                'idcoat' => null,
                'jumlahdlmgr' => 34.0,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 32.9,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 26.6,
            ],
            [
                'idformula' => '131',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 18.8,
            ],

            /**formula ke 132 */
            [
                'idformula' => '132',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 271.1,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 151.0,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 149.3,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 105.6,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 67.6,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 62.8,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 43.4,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 18.3,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 7.6,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '132',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 133 */
            [
                'idformula' => '133',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 275.3,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 216.6,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 153.5,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 92.1,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 70.4,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD29',
                'idcoat' => null,
                'jumlahdlmgr' => 34.3,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD43',
                'idcoat' => null,
                'jumlahdlmgr' => 19.9,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],
            [
                'idformula' => '133',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 43.1,
            ],

            /**formula ke 134 */
            [
                'idformula' => '134',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 544.8,
            ],
            [
                'idformula' => '134',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 324.9,
            ],
            [
                'idformula' => '134',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 38.3,
            ],
            [
                'idformula' => '134',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 32.8,
            ],
            [
                'idformula' => '134',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 9.8,
            ],
            [
                'idformula' => '134',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 1.1,
            ],

            /**formula ke 135 */
            [
                'idformula' => '135',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 594.9,
            ],
            [
                'idformula' => '135',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 189.1,
            ],
            [
                'idformula' => '135',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 68.8,
            ],
            [
                'idformula' => '135',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 59.6,
            ],
            [
                'idformula' => '135',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 11.3,
            ],
            [
                'idformula' => '135',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 8.2,
            ],
            [
                'idformula' => '135',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 4.1,
            ],

            /**formula ke 136 */
            [
                'idformula' => '136',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 589.7,
            ],
            [
                'idformula' => '136',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 188.1,
            ],
            [
                'idformula' => '136',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 68.8,
            ],
            [
                'idformula' => '136',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 59.0,
            ],
            [
                'idformula' => '136',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 11.8,
            ],
            [
                'idformula' => '136',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 11.2,
            ],
            [
                'idformula' => '136',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 7.4,
            ],

            /**formula ke 137 */
            [
                'idformula' => '137',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 707.2,
            ],
            [
                'idformula' => '137',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 154.2,
            ],
            [
                'idformula' => '137',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 27.8,
            ],
            [
                'idformula' => '137',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 20.3,
            ],
            [
                'idformula' => '137',
                'kode_produk' => 'MD29',
                'idcoat' => null,
                'jumlahdlmgr' => 11.7,
            ],
            [
                'idformula' => '137',
                'kode_produk' => 'MD46',
                'idcoat' => null,
                'jumlahdlmgr' => 6.4,
            ],
            [
                'idformula' => '137',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 4.1,
            ],

            /**formula ke 138 */
            [
                'idformula' => '138',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 662.8,
            ],
            [
                'idformula' => '138',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 172.6,
            ],
            [
                'idformula' => '138',
                'kode_produk' => 'MD30',
                'idcoat' => null,
                'jumlahdlmgr' => 68.4,
            ],
            [
                'idformula' => '138',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 28.8,
            ],

            /**formula ke 139 */
            [
                'idformula' => '139',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 668.9,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 142.1,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 56.8,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD82',
                'idcoat' => null,
                'jumlahdlmgr' => 28.4,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 14.2,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 11.4,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 8.5,
            ],
            [
                'idformula' => '139',
                'kode_produk' => 'MD41',
                'idcoat' => null,
                'jumlahdlmgr' => 0.7,
            ],

            /**formula ke 140 */
            [
                'idformula' => '140',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 683.5,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 92.3,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 64.8,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD90',
                'idcoat' => null,
                'jumlahdlmgr' => 39.3,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD745',
                'idcoat' => null,
                'jumlahdlmgr' => 28.5,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 13.7,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 6.9,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 4.9,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],
            [
                'idformula' => '140',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 2.0,
            ],

            /**formula ke 141 */
            [
                'idformula' => '141',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 543.4,
            ],
            [
                'idformula' => '141',
                'kode_produk' => 'MD721',
                'idcoat' => null,
                'jumlahdlmgr' => 362.2,
            ],
            [
                'idformula' => '141',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 49.8,
            ],
            [
                'idformula' => '141',
                'kode_produk' => 'MD10',
                'idcoat' => null,
                'jumlahdlmgr' => 3.6,
            ],

            /**formula ke 142 */
            [
                'idformula' => '142',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 51.6,
            ],
            [
                'idformula' => '142',
                'kode_produk' => 'MD85',
                'idcoat' => null,
                'jumlahdlmgr' => 353.5,
            ],
            [
                'idformula' => '142',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 344.0,
            ],
            [
                'idformula' => '142',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 154.9,
            ],
            [
                'idformula' => '142',
                'kode_produk' => 'MD66',
                'idcoat' => null,
                'jumlahdlmgr' => 45.7,
            ],
            [
                'idformula' => '142',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 4.0,
            ],
            [
                'idformula' => '142',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 3.0,
            ],

            /**formula ke 143 */
            [
                'idformula' => '143',
                'kode_produk' => 'MD721',
                'idcoat' => null,
                'jumlahdlmgr' => 228.8,
            ],
            [
                'idformula' => '143',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 221.9,
            ],
            [
                'idformula' => '143',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 212.4,
            ],
            [
                'idformula' => '143',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 159.8,
            ],
            [
                'idformula' => '143',
                'kode_produk' => 'MD724',
                'idcoat' => null,
                'jumlahdlmgr' => 55.2,
            ],
            [
                'idformula' => '143',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 54.7,
            ],
            [
                'idformula' => '143',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 23.4,
            ],

            /**formula ke 144 */
            [
                'idformula' => '144',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 220.3,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD721',
                'idcoat' => null,
                'jumlahdlmgr' => 225.1,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 204.1,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 153.3,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 55.6,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD724',
                'idcoat' => null,
                'jumlahdlmgr' => 51.7,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 24.9,
            ],
            [
                'idformula' => '144',
                'kode_produk' => 'MD725',
                'idcoat' => null,
                'jumlahdlmgr' => 21.1,
            ],

            /**formula ke 145 */
            [
                'idformula' => '145',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 592.5,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD55',
                'idcoat' => null,
                'jumlahdlmgr' => 181.2,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 61.0,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD72',
                'idcoat' => null,
                'jumlahdlmgr' => 58.6,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD86',
                'idcoat' => null,
                'jumlahdlmgr' => 25.4,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 23.9,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 11.0,
            ],
            [
                'idformula' => '145',
                'kode_produk' => 'MD70',
                'idcoat' => null,
                'jumlahdlmgr' => 6.0,
            ],

            /**formula ke 146 */
            [
                'idformula' => '146',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 353.7,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 336.0,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 88.4,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 44.2,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 26.5,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 26.5,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '146',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 147 */
            [
                'idformula' => '147',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 488.8,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 132.6,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 96.6,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 86.5,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 57.4,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 7.7,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.5,
            ],
            [
                'idformula' => '147',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 148 */
            [
                'idformula' => '148',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 293.4,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 219.1,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 203.6,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 81.4,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD76',
                'idcoat' => null,
                'jumlahdlmgr' => 74.2,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD21',
                'idcoat' => null,
                'jumlahdlmgr' => 4.8,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.8,
            ],
            [
                'idformula' => '148',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 149 */
            [
                'idformula' => '149',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 482.3,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 197.5,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 168.6,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 10.9,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD3',
                'idcoat' => null,
                'jumlahdlmgr' => 9.6,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 1.3,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 0.4,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.6,
            ],
            [
                'idformula' => '149',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.8,
            ],

            /**formula ke 150 */
            [
                'idformula' => '150',
                'kode_produk' => 'MD45',
                'idcoat' => null,
                'jumlahdlmgr' => 362.0,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 240.7,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD78',
                'idcoat' => null,
                'jumlahdlmgr' => 134.8,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 105.9,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 43.3,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 38.5,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD735',
                'idcoat' => null,
                'jumlahdlmgr' => 13.5,
            ],
            [
                'idformula' => '150',
                'kode_produk' => 'MD13',
                'idcoat' => null,
                'jumlahdlmgr' => 3.9,
            ],

            /**formula ke 151 */
            [
                'idformula' => '151',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 454.3,
            ],
            [
                'idformula' => '151',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 376.4,
            ],
            [
                'idformula' => '151',
                'kode_produk' => 'MD725',
                'idcoat' => null,
                'jumlahdlmgr' => 68.8,
            ],
            [
                'idformula' => '151',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 21.2,
            ],
            [
                'idformula' => '151',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 15.2,
            ],
            [
                'idformula' => '151',
                'kode_produk' => 'MD11',
                'idcoat' => null,
                'jumlahdlmgr' => 5.1,
            ],

            /**formula ke 152 */
            [
                'idformula' => '152',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 313.3,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 246.0,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 105.6,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 74.9,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 57.6,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 42.6,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 8.5,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD91',
                'idcoat' => null,
                'jumlahdlmgr' => 6.8,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 42.8,
            ],
            [
                'idformula' => '152',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 42.8,
            ],

            /**formula ke 153 */
            [
                'idformula' => '153',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 326.4,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 234.6,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 143.5,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 110.7,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 31.4,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 22.5,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 5.9,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 43.7,
            ],
            [
                'idformula' => '153',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 21.9,
            ],

            /**formula ke 154 */
            [
                'idformula' => '154',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 550.6,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 115.9,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD29',
                'idcoat' => null,
                'jumlahdlmgr' => 96.6,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 48.3,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 48.3,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 27.0,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD150',
                'idcoat' => null,
                'jumlahdlmgr' => 44.3,
            ],
            [
                'idformula' => '154',
                'kode_produk' => 'MD160',
                'idcoat' => null,
                'jumlahdlmgr' => 22.2,
            ],

            /**formula ke 155 */
            [
                'idformula' => '155',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 393.0,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 278.4,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 119.5,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD73',
                'idcoat' => null,
                'jumlahdlmgr' => 99.1,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD17',
                'idcoat' => null,
                'jumlahdlmgr' => 23.7,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 16.9,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 12.7,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD7',
                'idcoat' => null,
                'jumlahdlmgr' => 11.5,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 3.3,
            ],
            [
                'idformula' => '155',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 1.7,
            ],

            /**formula ke 156 */
            [
                'idformula' => '156',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 378.1,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 141.0,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD79',
                'idcoat' => null,
                'jumlahdlmgr' => 121.0,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD5',
                'idcoat' => null,
                'jumlahdlmgr' => 115.3,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 65.7,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD84',
                'idcoat' => null,
                'jumlahdlmgr' => 51.9,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD62',
                'idcoat' => null,
                'jumlahdlmgr' => 27.7,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 26.9,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 17.3,
            ],
            [
                'idformula' => '156',
                'kode_produk' => 'MD28',
                'idcoat' => null,
                'jumlahdlmgr' => 9.6,
            ],

            /**formula ke 157 */
            [
                'idformula' => '157',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 380.1,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 244.9,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD75',
                'idcoat' => null,
                'jumlahdlmgr' => 140.6,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD98',
                'idcoat' => null,
                'jumlahdlmgr' => 89.2,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD29',
                'idcoat' => null,
                'jumlahdlmgr' => 68.1,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 20.9,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 11.5,
            ],
            [
                'idformula' => '157',
                'kode_produk' => 'MD2',
                'idcoat' => null,
                'jumlahdlmgr' => 3.7,
            ],

            /**formula ke 158 */
            [
                'idformula' => '158',
                'kode_produk' => 'MD74',
                'idcoat' => null,
                'jumlahdlmgr' => 452.4,
            ],
            [
                'idformula' => '158',
                'kode_produk' => 'MD27',
                'idcoat' => null,
                'jumlahdlmgr' => 206.1,
            ],
            [
                'idformula' => '158',
                'kode_produk' => 'MD20',
                'idcoat' => null,
                'jumlahdlmgr' => 137.7,
            ],
            [
                'idformula' => '158',
                'kode_produk' => 'MD4',
                'idcoat' => null,
                'jumlahdlmgr' => 110.6,
            ],
            [
                'idformula' => '158',
                'kode_produk' => 'MD95',
                'idcoat' => null,
                'jumlahdlmgr' => 25.1,
            ],
            [
                'idformula' => '158',
                'kode_produk' => 'MD32',
                'idcoat' => null,
                'jumlahdlmgr' => 24.1,
            ],

            /**formula ke 159 */
            [
                'idformula' => '159',
                'kode_produk' => 'MD50',
                'idcoat' => null,
                'jumlahdlmgr' => 344.8,
            ],
            [
                'idformula' => '159',
                'kode_produk' => 'MD64',
                'idcoat' => null,
                'jumlahdlmgr' => 272.3,
            ],
            [
                'idformula' => '159',
                'kode_produk' => 'MD51',
                'idcoat' => null,
                'jumlahdlmgr' => 258.4,
            ],
            [
                'idformula' => '159',
                'kode_produk' => 'MD6',
                'idcoat' => null,
                'jumlahdlmgr' => 79.2,
            ],
            [
                'idformula' => '159',
                'kode_produk' => 'MD1',
                'idcoat' => null,
                'jumlahdlmgr' => 33.8,
            ],

        ];

        foreach ($detailformula as $df) {
            DetailFormula::create($df);
        }
    }
}
