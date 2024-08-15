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
                'RGBA' => 'rgba(193, 189, 179, 1.0)',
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '7',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '8',
                'idmobil' => '2',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '8',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '9',
                'idmobil' => '6',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '9',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '9',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '10',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '10',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '12',
                'idmobil' => '5',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '13',
                'idmobil' => '7',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '14',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '14',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '14',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '15',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '15',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '16',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '16',
                'idmobil' => '8',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '6',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '6',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '3',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '7',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '17',
                'idmobil' => '2',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '18',
                'idmobil' => '9',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '19',
                'idmobil' => '4',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '21',
                'idmobil' => '10',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '22',
                'idmobil' => '11',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '23',
                'idmobil' => '12',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '24',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '25',
                'idmobil' => '15',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '25',
                'idmobil' => '15',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '16',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '26',
                'idmobil' => '15',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '27',
                'idmobil' => '12',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '28',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '28',
                'idmobil' => '14',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '28',
                'idmobil' => '13',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' =>'29',
                'idmobil' => '18',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '30',
                'idmobil' => '19',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '31',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '32',
                'idmobil' => '21',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '33',
                'idmobil' => '22',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '35',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '35',
                'idmobil' => '20',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '36',
                'idmobil' => '23',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '36',
                'idmobil' => '24',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '37',
                'idmobil' => '22',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '38',
                'idmobil' => '25',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '39',
                'idmobil' => '26',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '40',
                'idmobil' => '27',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '40',
                'idmobil' => '28',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '42',
                'idmobil' => '28',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '43',
                'idmobil' => '30',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '44',
                'idmobil' => '31',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '45',
                'idmobil' => '32',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '46',
                'idmobil' => '33',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '47',
                'idmobil' => '32',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '48',
                'idmobil' => '34',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '49',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '50',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '51',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '52',
                'idmobil' => '35',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '53',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '54',
                'idmobil' => '38',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '54',
                'idmobil' => '39',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '55',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '55',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '56',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '57',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '57',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '58',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '59',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '59',
                'idmobil' => '41',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '43',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '42',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '60',
                'idmobil' => '41',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '61',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '62',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '63',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '64',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '65',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '66',
                'idmobil' => '45',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '67',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '68',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '68',
                'idmobil' => '47',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '69',
                'idmobil' => '48',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '70',
                'idmobil' => '46',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '71',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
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
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '73',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '73',
                'idmobil' => '37',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '74',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '74',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '75',
                'idmobil' => '49',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '76',
                'idmobil' => '44',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '77',
                'idmobil' => '40',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
            [
                'idusers' => '1',
                'idwarna' => '78',
                'idmobil' => '50',
                'tahunformula' => 2020,
                'RGBA' => null,
                'status' => 'Disetujui'
            ],
        ];

        foreach ($formula as $f) {
            Formula::create($f);
        }
    }
}
