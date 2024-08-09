<?php

namespace Database\Seeders;

use App\Models\RasioAux;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RasioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rasio = [
            /**epoxy primer E58*/
            [
                'kode_produk_utama' => 'E58',
                'keterangan' => null,
                'kode_produk_pendukung' => 'E58',
                'keterangan1' => 'Epoxy Primer E58',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'E58',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Hardener E58',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'E58',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Thinner E58',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 2.00,
            ],

            /**Surfacer 6116 Cs1*/
            [
                'kode_produk_utama' => 'Surfacer6116 Cs1',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Surfacer6116 Cs1',
                'keterangan1' => 'Surfacer 6116 Cs1',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs1',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Hardener 6116',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs1',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Thinner 6116',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 2.00,
            ],



            [
                'kode_produk_utama' => 'Surfacer6116 Cs1',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'Surfacer6116 Cs1',
                'keterangan1' => 'Surfacer 6116 Cs1',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs1',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'Hardener 6116',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs1',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'NS Reducer',
                'keterangan1' => 'NS Reducer',
                'rasio' => 2.50,
            ],


            /**Surfacer 6116 Cs2*/
            [
                'kode_produk_utama' => 'Surfacer6116 Cs2',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Surfacer6116 Cs2',
                'keterangan1' => 'Surfacer 6116 Cs2',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs2',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Hardener 6116',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs2',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Thinner 6116',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 2.00,
            ],



            [
                'kode_produk_utama' => 'Surfacer6116 Cs2',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'Surfacer6116 Cs2',
                'keterangan1' => 'Surfacer 6116 Cs2',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs2',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'Hardener 6116',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs2',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'NS Reducer',
                'keterangan1' => 'NS Reducer',
                'rasio' => 2.50,
            ],


            /**Surfacer 6116 Cs3*/
            [
                'kode_produk_utama' => 'Surfacer6116 Cs3',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Surfacer6116 Cs3',
                'keterangan1' => 'Surfacer 6116 Cs3',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs3',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Hardener 6116',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs3',
                'keterangan' => 'Sanding',
                'kode_produk_pendukung' => 'Thinner 6116',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 2.00,
            ],


            [
                'kode_produk_utama' => 'Surfacer6116 Cs3',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'Surfacer6116 Cs3',
                'keterangan1' => 'Surfacer 6116 Cs3',
                'rasio' => 5.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs3',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'Hardener 6116',
                'keterangan1' => 'Hardener',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Surfacer6116 Cs3',
                'keterangan' => 'Non Sanding',
                'kode_produk_pendukung' => 'NS Reducer',
                'keterangan1' => 'NS Reducer',
                'rasio' => 2.50,
            ],


            /**Clearcoat 1200s*/
            [
                'kode_produk_utama' => 'Clear 1200',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Clear 1200',
                'keterangan1' => 'Clearcoat MS 1200s',
                'rasio' => 2.00,
            ],
            [
                'kode_produk_utama' => 'Clear 1200',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Hardener 1200',
                'keterangan1' => 'Hardener 1200 (khusus)',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Clear 1200',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Thinner 1200',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 0.30,
            ],

            /**Clearcoat 2850*/
            [
                'kode_produk_utama' => 'Clear 2850',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Clear 2850',
                'keterangan1' => 'Clearcoat HS 2850',
                'rasio' => 2.00,
            ],
            [
                'kode_produk_utama' => 'Clear 2850',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Hardener 2850',
                'keterangan1' => 'Hardener 2850 (khusus)',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Clear 2850',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Thinner 2850',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 0.30,
            ],


            /**Clearcoat 3888*/
            [
                'kode_produk_utama' => 'Clear 3888',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Clear 3888',
                'keterangan1' => 'Clearcoat Super Fast Dry 3888',
                'rasio' => 4.00,
            ],
            [
                'kode_produk_utama' => 'Clear 3888',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Hardener 3888',
                'keterangan1' => 'Hardener 3888 (khusus)',
                'rasio' => 1.00,
            ],
            [
                'kode_produk_utama' => 'Clear 3888',
                'keterangan' => null,
                'kode_produk_pendukung' => 'Thinner 3888',
                'keterangan1' => 'Medusa Thinner',
                'rasio' => 1.00,
            ],
            

            
         
        ];

        foreach ($rasio as $r) {
            RasioAux::create($r);
        }
    }
}
