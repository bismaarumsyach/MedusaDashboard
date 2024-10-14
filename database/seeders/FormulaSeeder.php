<?php

namespace Database\Seeders;

use App\Models\Formula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FormulaSeeder extends Seeder
{
    /**
     * 1-10
     */
    public function run(): void
    {
         // Hapus foreign key constraint
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('formula')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $formula = [
            [
                'idusers' => '1',
                'idwarna' => '1',
                'idmobil' => '1',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(196, 195, 183, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '2',
                'idmobil' => '2',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(30, 31, 35, 1.0)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '3',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(167, 159, 141, 1.0)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '4',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(130, 136, 139, 1.0)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '4',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(130, 144, 151, 1.0)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '5',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(31, 70, 114, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '6',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(24, 32, 64, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(126, 22, 30, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(137, 26, 34, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(130, 29, 36, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 11-20
         */
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(132, 27, 33, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(118, 22, 27, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(135, 37, 40, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '8',
                'idmobil' => '2',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(90, 34, 30, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '8',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(119, 50, 30, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '9',
                'idmobil' => '6',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(29, 27, 25, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '9',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(29, 25, 24, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '9',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(75, 16, 20, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '10',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(22, 20, 19, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '10',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(36, 20, 21, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 21-30
         */
            [
                'idusers' => '1',
                'idwarna' => '11',
                'idmobil' => '2',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(126, 13, 24, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(102, 28, 20, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(142, 61, 27, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(114, 29, 21, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(128, 41, 21, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(143, 46, 26, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(136, 48, 25, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(127, 44, 22, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(157, 157, 157, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(173, 174, 171, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 31-40
         */
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(157, 157, 155, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '7',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(169, 167, 161, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '14',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(78, 87, 103, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '14',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(84, 90, 95, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '14',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(86, 89, 97, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '15',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(78, 78, 83, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '15',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(103, 107, 110, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '16',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(163, 165, 155, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '16',
                'idmobil' => '8',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(161, 161, 150, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '6',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(203, 202, 191, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 41-50
         */
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(211, 210, 198, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(221, 223, 213, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(198, 199, 192, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(205, 208, 198, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(216, 218, 206, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(214, 215, 204, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '6',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(217, 218, 204, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(217, 220, 212, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '7',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(216, 217, 208, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '2',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(220, 220, 210, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 51-60
         */
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(32, 32, 32, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(36, 36, 36, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(21, 21, 21, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(23, 23, 23, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(26, 26, 26, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '9',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(17, 17, 17, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(13, 13, 12, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(15, 15, 15, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(20, 20, 20, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(19, 19, 19, 1)',
                'status' => 'Disetujui'
            ],


        /**
         * 61-70
         */
            [
                'idusers' => '1',
                'idwarna' => '20',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(210, 170, 38, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '21',
                'idmobil' => '10',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(158, 23, 37, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '22',
                'idmobil' => '11',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(48, 52, 58, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '23',
                'idmobil' => '12',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(222, 224, 216, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '24',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(164, 165, 162, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '25',
                'idmobil' => '15',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(209, 211, 203, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '25',
                'idmobil' => '15',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(201, 202, 195, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '16',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(66, 63, 66, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(86, 84, 85, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '15',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(99, 96, 99, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 71-80
         */
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '17',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(78, 76, 77, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '27',
                'idmobil' => '12',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(161, 161, 159, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '28',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(139, 14, 27, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '28',
                'idmobil' => '14',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(122, 12, 24, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '28',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(113, 14, 21, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' =>'29',
                'idmobil' => '18',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(206, 168, 22, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '30',
                'idmobil' => '19',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(35, 35, 35, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '31',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(198, 205, 202, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '32',
                'idmobil' => '21',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(191, 192, 187, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '33',
                'idmobil' => '22',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(71, 69, 69, 1)',
                'status' => 'Disetujui'
            ],


            /**
             * 81-90
             */
            [
                'idusers' => '1',
                'idwarna' => '34',
                'idmobil' => '22',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(122, 134, 135, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '35',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(43, 42, 48, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '35',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(42, 34, 41, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '36',
                'idmobil' => '23',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(179, 194, 194, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '36',
                'idmobil' => '24',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(180, 193, 192, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '37',
                'idmobil' => '22',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(123, 141, 140, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '38',
                'idmobil' => '25',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(133, 10, 36, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '39',
                'idmobil' => '26',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(122, 0, 15, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '40',
                'idmobil' => '27',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(169, 187, 187, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '40',
                'idmobil' => '28',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(168, 186, 185, 1)',
                'status' => 'Disetujui'
            ],


        /**
         * 91-100
         */
            [
                'idusers' => '1',
                'idwarna' => '41',
                'idmobil' => '29',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(33, 38, 50, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '42',
                'idmobil' => '28',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(79, 103, 111, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '43',
                'idmobil' => '30',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(20, 33, 46, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '44',
                'idmobil' => '31',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(26, 41, 47, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '45',
                'idmobil' => '32',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(101, 154, 160, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '46',
                'idmobil' => '33',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(97, 116, 119, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '47',
                'idmobil' => '32',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(131, 85, 62, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '48',
                'idmobil' => '34',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(111, 22, 41, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '49',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(175, 196, 195, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '50',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(106, 109, 103, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 101-110
         */
            [
                'idusers' => '1',
                'idwarna' => '51',
                'idmobil' => '36',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(77, 76, 73, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '51',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(131, 160, 164, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '52',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(37, 26, 27, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(177, 187, 187, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(173, 184, 183, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(174, 186, 185, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '54',
                'idmobil' => '38',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(174, 186, 185, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '54',
                'idmobil' => '39',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(169, 179, 182, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '55',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(158, 179, 178, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '55',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(135, 155, 151, 1)',
                'status' => 'Disetujui'
            ],


        /**
         * 111-120
         */
            [
                'idusers' => '1',
                'idwarna' => '56',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(161, 179, 176, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '56',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(111, 127, 131, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '57',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(93, 113, 116, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '57',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(88, 112, 116, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(76, 96, 103, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(134, 151, 159, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(132, 152, 159, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(127, 147, 154, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '59',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(132, 149, 157, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '59',
                'idmobil' => '41',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(132, 149, 157, 1)',
                'status' => 'Disetujui'
            ],

            /**
             * 121-130
             */
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(99, 137, 150, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(99, 121, 129, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(60, 65, 75, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(41, 49, 58, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(49, 55, 62, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '43',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(66, 86, 97, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(66, 82, 92, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '41',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(56, 68, 79, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(58, 73, 86, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(33, 48, 63, 1)',
                'status' => 'Disetujui'
            ],

        /**
         * 131-140
         */
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(71, 94, 104, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '62',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(121, 126, 139, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '63',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(31, 48, 58, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(39, 50, 60, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(43, 54, 62, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(34, 38, 48, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '65',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(38, 42, 53, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(34, 42, 57, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(41, 49, 61, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '45',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(26, 30, 42, 1)',
                'status' => 'Disetujui'
            ],


        /**
         * 141-150
         */
            [
                'idusers' => '1',
                'idwarna' => '67',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(106, 24, 40, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '67',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(84, 13, 27, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '68',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(162, 11, 42, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '68',
                'idmobil' => '47',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(171, 6, 38, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '69',
                'idmobil' => '48',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(177, 94, 34, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(94, 93, 88, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(105, 111, 105, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(105, 104, 98, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(102, 101, 95, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '71',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(84, 46, 42, 1)',
                'status' => 'Disetujui'
            ],


            /**
         * 151-159
         */
            [
                'idusers' => '1',
                'idwarna' => '72',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(49, 37, 47, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '73',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(64, 96, 92, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '73',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(86, 109, 108, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '74',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(0, 89, 159, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '74',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(0, 93, 164, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '75',
                'idmobil' => '49',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(25, 52, 97, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '76',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(0, 97, 166, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '77',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(2, 78, 177, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '78',
                'idmobil' => '50',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(118, 16, 21, 1)',
                'status' => 'Disetujui'
            ],
        ];

        foreach ($formula as $f) {
            Formula::create($f);
        }
    }
}
