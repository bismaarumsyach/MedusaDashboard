<?php

namespace Database\Seeders;

use App\Models\JProduk;
use App\Models\Warna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisproduk = [
            [
                'jenis_produk' => 'Degreaser'
            ],
            [
                'jenis_produk' => 'Plastic Primer'
            ],
            [
                'jenis_produk' => 'Epoxy Primer'
            ],
            [
                'jenis_produk' => 'Dempul'
            ],
            [
                'jenis_produk' => 'Surfacer'
            ],
            [
                'jenis_produk' => 'Binder'
            ],
            [
                'jenis_produk' => 'Thinner'
            ],
            [
                'jenis_produk' => 'Basecoat'
            ],
            [
                'jenis_produk' => 'Clearcoat'
            ],
            [
                'jenis_produk' => 'Hardener'
            ],
        ];

        foreach ($jenisproduk as $jp) {
            JProduk::create($jp);
        }
    }
}
