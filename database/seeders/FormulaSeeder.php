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
                'RGBA' => 'rgba(24, 24, 24, 1)',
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
                'RGBA' => 'rgba(141, 139, 126, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '35',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(53, 41, 41, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '35',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(39, 27, 27, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '36',
                'idmobil' => '23',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(153, 158, 152, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '36',
                'idmobil' => '24',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(204, 206, 205, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '37',
                'idmobil' => '22',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(158, 0, 26, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '38',
                'idmobil' => '25',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(180, 169, 151, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '39',
                'idmobil' => '26',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(157, 0, 21, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '40',
                'idmobil' => '27',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(207, 204, 197, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '40',
                'idmobil' => '28',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(197, 199, 198, 1)',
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
                'RGBA' => 'rgba(4, 6, 5, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '42',
                'idmobil' => '28',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(102, 97, 94, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '43',
                'idmobil' => '30',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(9, 9, 19, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '44',
                'idmobil' => '31',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(141, 150, 147, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '45',
                'idmobil' => '32',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(10, 11, 13, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '46',
                'idmobil' => '33',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(98, 93, 88, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '47',
                'idmobil' => '32',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(117, 56, 35, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '48',
                'idmobil' => '34',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(124, 0, 24, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '49',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(184, 179, 173, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '50',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(81, 73, 62, 1)',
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
                'RGBA' => 'rgba(90, 74, 61, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '51',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(102, 92, 82, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '52',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(31, 9, 11, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(205, 204, 202, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(209, 208, 204, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(206, 208, 207, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '54',
                'idmobil' => '38',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(197, 198, 192, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '54',
                'idmobil' => '39',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(199, 199, 197, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '55',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(177, 162, 145, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '55',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(170, 162, 143, 1)',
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
                'RGBA' => 'rgba(160, 142, 130, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '56',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(149, 131, 119, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '57',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(111, 99, 84, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '57',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(132, 116, 101, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(178, 169, 158, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(156, 149, 139, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(155, 150, 144, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(141, 145, 144, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '59',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(160, 148, 132, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '59',
                'idmobil' => '41',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(164, 155, 146, 1)',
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
                'RGBA' => 'rgba(61, 59, 60, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(63, 59, 58, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(58, 56, 57, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(83, 72, 68, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(66, 66, 66, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '43',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(63, 63, 63, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(56, 56, 58, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '41',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(83, 82, 83, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(44, 44, 44, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(30, 31, 33, 1)',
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
                'RGBA' => 'rgba(37, 42, 46, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '62',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(86, 81, 77, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '63',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(143, 124, 120, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(30, 31, 30, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(17, 19, 19, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(20, 21, 23, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '65',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(8, 10, 9, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(24, 25, 26, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(13, 13, 13, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '45',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(10, 12, 13, 1)',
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
                'RGBA' => 'rgba(89, 2, 11, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '67',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(133, 0, 1, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '68',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(99, 9, 21, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '68',
                'idmobil' => '47',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(144, 0, 0, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '69',
                'idmobil' => '48',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(143, 47, 1, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(83, 74, 59, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(76, 66, 53, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(112, 95, 77, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(85, 69, 53, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '71',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(65, 34, 24, 1)',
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
                'RGBA' => 'rgba(22, 16, 16, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '73',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(76, 77, 63, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '73',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(69, 71, 58, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '74',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(3, 60, 104, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '74',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(1, 62, 109, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '75',
                'idmobil' => '49',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(14, 19, 39, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '76',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(4, 75, 120, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '77',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(3, 31, 95, 1)',
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '78',
                'idmobil' => '50',
                'tahunformula' => 2020,
                'RGBA' => 'rgba(129, 1, 0, 1)',
                'status' => 'Disetujui'
            ],
        ];

        foreach ($formula as $f) {
            Formula::create($f);
        }
    }
}
