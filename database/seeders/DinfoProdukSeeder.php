<?php

namespace Database\Seeders;

use App\Models\Detailinfoproduk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DinfoProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dinfoproduk = [
            [
                'idjudul' => '1',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Material ini disiapkan untuk membersihkan permukaan, menghilangkan lemak, silikon, dan kotoran yang tidak larut dengan air sebelum pengecatan primer dan top coat.
                    Degreaser Medusa digunakan setelah pengamplasan.
                    EOT,
            ],
            [
                'idjudul' => '1',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Tools
                    Kain lap bersih yang bisa menyerap solvent (kain katun, kimtek)
                    Spray gun atau alat semprot manual (alat semprot untuk tanaman dll)
                    EOT,
            ],
            [
                'idjudul' => '1',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Blowing atau tiup dengan air gun terlebih dahulu, untuk membersihkan debu halus atau kotoran yang menyebabkan baret pada waktu pengelapan.
                    Aplikasi menggunakan 2 kain lap bersih (kain katun):
                    Kain lap pertama dibasahi dengan degreaser / panel terlebih dahulu di semprot dengan alat semprot yang berisi degreaser untuk melarutkan kotoran (kontaminan).
                    Lap kedua mengangkat kotoran dan mengeringkan (Wipe on Wipe off)
                    Jangan biarkan degreaser kering dengan sendirinya.
                    EOT,
            ],


            [
                'idjudul' => '2',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Memberikan daya lekat dari substrates plastic (tipe thermoplastic) terhadap topcoat di atasnya.
                    EOT,
            ],
            [
                'idjudul' => '2',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Cuci panel dengan air sabun / detergent
                    Keringkan dan panaskan +/- 10 menit dengan panas sekitar 60 derajat
                    Amplas menggunakan scotbright abu-abu atau amplas grid 1000/1500
                    Di blow dan degreaser kemudian di tack rag
                    Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)
                    EOT,
            ],
            [
                'idjudul' => '2',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle1,3-1,4 (gravity spray gun)
                    Pressure gauge
                    EOT,
            ],
            [
                'idjudul' => '2',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    RFU (Ready For Use)
                    EOT,
            ],
            [
                'idjudul' => '2',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Aplikasi 1 lapis medium
                    Flash off 15-30 menit sebelum di aplikasi topcoat
                    Tidak di sarankan untuk dilapisi dempul diatasnya
                    EOT,
            ],


            [
                'idjudul' => '3',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Memiliki ketahanan karat yang baik
                    Memberikan daya rekat yang baik
                    Substrates: Bare Steel, Aluminium, Galvanised Steel
                    Cocok juga untuk industri
                    EOT,
            ],
            [
                'idjudul' => '3',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Degreasing dan derusting
                    Sanding, blowing, degreaser dan tack rag
                    Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)
                    EOT,
            ],
            [
                'idjudul' => '3',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle 1,4-1,6 (Gravity Spray gun)
                    Pressure gauge
                    Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama
                    Penggaris
                    EOT,
            ],
            [
                'idjudul' => '3',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    5 (E 58 ) : 1 (H 58 ) : 2 (Medusa Thinner) (By Volume)
                    5 Epoxy : 1 Hardener : 2 Thinner
                    EOT,
            ],
            [
                'idjudul' => '3',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Aplikasi 2 lapis
                    Flash off antar lapisan 3 menit
                    Recoating
                    <ul>
                        Air dry 25 menit sebelum di topcoat 2K Productive Primer 6116
                        Air dry 60 menit sebelum dilapisi dempul BPO Medusa 3545B
                    </ul>
                    EOT,
            ],


            [
                'idjudul' => '4',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Untuk mengembalikan bentuk substrates seperti Bare Steel, Aluminium, dan Galvanised Steel.
                    EOT,
            ],
            [
                'idjudul' => '4',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Dilakukan pengamplasan dan Feather Edging untuk panel yang luka
                    Blowing, degreaser dan tack rag (kain lap khusus untuk mengangkat debu dan kotoran)
                    EOT,
            ],
            [
                'idjudul' => '4',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Kape dan fleksibel kape
                    Jidar (Spreader)
                    Blok pengamplas
                    Single action, Double action, Orbitol Sander
                    Amplas grade P80, P120, P220/240, P320/400
                    Air gun (pistol udara)
                    Ruka – ruka
                    Timbangan
                    EOT,
            ],
            [
                'idjudul' => '4',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    100 (3545B) : 2-3 (Hardener) (By Weight)
                    100 Gr Dempul : 2-3 Gr Hardener
                    Pastikan mixing ratio harus sesuai TDS
                    EOT,
            ],
            [
                'idjudul' => '4',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Aplikasi jangan langsung tebal / step by step, maksimum ketebalan 3 milimeter
                    Gunakan fleksibel Kape untuk area melengkung atau bulat, gunakan masking tape terlebih dahulu secara bertahap suapaya tidak merubah garis karakter atau nat
                    Dempul harus di aplikasikan di atas permukaan yang di sanding
                    Penggunaan jidar hanya untuk memastikan kerataan dempul di area yang rata
                    Pastikan pengamplasan dempul setelah kering 15-20 menit (Indikasi pengeringan dempul diliat dari area tepi yang paling tipis)
                    EOT,
            ],


            [
                'idjudul' => '5',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Untuk meratakan permukaan (mengisi lubang-lubang jarum dan baret halus)
                    Mencegah absorb terhadap topcoat
                    Untuk menambah daya lekat terhadap undercoat dan topcoat
                    Menaikan produktivitas
                    EOT,
            ],
            [
                'idjudul' => '5',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Pastikan permukaan dempul sudah sempurna (dempul sudah dalam kondisi kering sempurna, pengamplasan terakhir menggunakan grade 400, permukan rata)
                    Blowing, degreaser dan tack rag (kain lap khusus untuk mengangkat debu dan kotoran)
                    Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)
                    EOT,
            ],
            [
                'idjudul' => '5',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle 1,4-1,6 (Gravity Spray gun)
                    Pressure gauge
                    Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama
                    Penggaris
                    EOT,
            ],
            [
                'idjudul' => '5',
                'subjudul'  => 'Mixing Ratio Sanding',
                'isi' => <<<EOT
                    5 (6116 Cs1/ Cs 2/ Cs 3) : 1 (6111) : 2 (Medusa Thinner)
                    5 Surfacer : 1 Hardner : 2 Thinner
                    EOT,
            ],
            [
                'idjudul' => '5',
                'subjudul'  => 'Mixing Ratio Non Sanding',
                'isi' => <<<EOT
                    5 (6116 Cs1/ Cs 2/ Cs 3) : 1 (6111) : 2,5 (Medusa NS Reducer)
                    5 Surfacer : 1 Hardner : 2,5 NS Reducer
                    EOT,
            ],



            [
                'idjudul' => '6',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Sebagai binder yang ditambahkan ke dalam semua pasta.
                    EOT,
            ],



            [
                'idjudul' => '7',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Cocok sebagai pengencer dan pelarut produk Medusa.
                    EOT,
            ],



            [
                'idjudul' => '8',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Memberikan warna dan memberi daya tutup.
                    EOT,
            ],
            [
                'idjudul' => '8',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Pastikan panel sudah di amplas menggunakan grade P600-P800
                    Blowing, degreaser, dan tack rag (kain lap khusus untuk mengangkat debu dan kotoran)
                    Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)
                    EOT,
            ],
            [
                'idjudul' => '8',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)
                    Pressure gauge
                    Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama
                    Penggaris
                    EOT,
            ],
            [
                'idjudul' => '8',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    1 (Medusa Basecoat) : 1 (Medusa Thinner) (By Volume)
                    1 Basecoat : 1 Thinner
                    EOT,
            ],
            [
                'idjudul' => '8',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Aplikasi 2 coat medium dengan flash off 1-3 menit dan dilanjutkan 1 coat dropcoat / motling correction (khusus untuk warna metalik dan pearl)
                    Untuk warna solid, aplikasi 1 coat dropcoat langsung 1 coat medium dan flash off sekitar 1-3 menit selanjutnya wetcoat
                    EOT,
            ],



            [
                'idjudul' => '9',
                'subjudul'  => 'Informasi Umum',
                'isi' => <<<EOT
                    Clear 2 komponen Acrylic Urethane
                    Mudah diaplikasi
                    Cepat Kering
                    Dapat digunakan untuk spot repair, panel repair dan overall repair
                    Memiliki ketahanan cuaca yang baik
                    Halus dan Hi gloss
                    Oven / Bake 30 menit, 60 derajat celcius
                    EOT,
            ],
            [
                'idjudul' => '9',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Memproteksi basecoat.
                    Mendapatkan performance yang halus, mengkilat dan licin.
                    EOT,
            ],
            [
                'idjudul' => '9',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Pastikan basecoat kering
                    Tack rag (kain lap untuk membersihkan debu)
                    Setting spray gun (Pressure disesuaikan sesuai detail masing-masing clearcoat)
                    EOT,
            ],
            [
                'idjudul' => '9',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)
                    Pressure gauge
                    Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama
                    Penggaris
                    EOT,
            ],
            [
                'idjudul' => '9',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    Clear 1200s = 2 (1200s) : 1 (1201s) + 10% (Medusa Thinner) (By Volume)
                    Clear 2850 = 2 (2850) : 1 (2851) + 10% (Medusa Thinner) (By Volume)
                    Clear 3888 = 4 (3888) : 1 (3880) : 1 (Medusa Thinner) (By Volume)
                    EOT,
            ],
            [
                'idjudul' => '9',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Clear 1200s / 2850 = Aplikasi 1 coat medium dengan flash off 5 menit dan dilanjutkan 1 coat wetcoat / fullcoat
                    Clear 3888 = Aplikasi 1 coat medium langsung dilanjutkan 1 coat wetcoat / fullcoat tanpa flash off
                    EOT,
            ],



            [
                'idjudul' => '10',
                'subjudul'  => 'Informasi Umum',
                'isi' => <<<EOT
                    Clear 2 komponen Acrylic Urethane
                    Mudah diaplikasi
                    Cepat Kering
                    Dapat digunakan untuk spot repair, panel repair dan overall repair
                    Memiliki ketahanan cuaca yang baik
                    Halus dan Hi gloss
                    Oven / Bake 30 menit, 60 derajat celcius
                    EOT,
            ],
            [
                'idjudul' => '10',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Memproteksi basecoat.
                    Mendapatkan performance yang halus, mengkilat dan licin.
                    EOT,
            ],
            [
                'idjudul' => '10',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Pastikan basecoat kering
                    Tack rag (kain lap untuk membersihkan debu)
                    Setting spray gun (Pressure disesuaikan sesuai detail masing-masing clearcoat)
                    EOT,
            ],
            [
                'idjudul' => '10',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)
                    Pressure gauge
                    Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama
                    Penggaris
                    EOT,
            ],
            [
                'idjudul' => '10',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    Clear 1200s = 2 (1200s) : 1 (1201s) + 10% (Medusa Thinner) (By Volume)
                    Clear 2850 = 2 (2850) : 1 (2851) + 10% (Medusa Thinner) (By Volume)
                    Clear 3888 = 4 (3888) : 1 (3880) : 1 (Medusa Thinner) (By Volume)
                    EOT,
            ],
            [
                'idjudul' => '10',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Clear 1200s / 2850 = Aplikasi 1 coat medium dengan flash off 5 menit dan dilanjutkan 1 coat wetcoat / fullcoat
                    Clear 3888 = Aplikasi 1 coat medium langsung dilanjutkan 1 coat wetcoat / fullcoat tanpa flash off
                    EOT,
            ],



            [
                'idjudul' => '11',
                'subjudul'  => 'Informasi Umum',
                'isi' => <<<EOT
                    Clear 2 komponen Acrylic Urethane
                    Mudah diaplikasi
                    Cepat Kering
                    Dapat digunakan untuk spot repair, panel repair dan overall repair
                    Memiliki ketahanan cuaca yang baik
                    Halus dan Hi gloss
                    Air dry 20 menit (Disarankan untuk tidak di oven)
                    EOT,
            ],
            [
                'idjudul' => '11',
                'subjudul'  => 'Fungsi',
                'isi' => <<<EOT
                    Memproteksi basecoat.
                    Mendapatkan performance yang halus, mengkilat dan licin.
                    EOT,
            ],
            [
                'idjudul' => '11',
                'subjudul'  => 'Persiapan Sebelum Aplikasi',
                'isi' => <<<EOT
                    Pastikan basecoat kering
                    Tack rag (kain lap untuk membersihkan debu)
                    Setting spray gun (Pressure disesuaikan sesuai detail masing-masing clearcoat)
                    EOT,
            ],
            [
                'idjudul' => '11',
                'subjudul'  => 'Tools',
                'isi' => <<<EOT
                    Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)
                    Pressure gauge
                    Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama
                    Penggaris
                    EOT,
            ],
            [
                'idjudul' => '11',
                'subjudul'  => 'Mixing Ratio',
                'isi' => <<<EOT
                    Clear 1200s = 2 (1200s) : 1 (1201s) + 10% (Medusa Thinner) (By Volume)
                    Clear 2850 = 2 (2850) : 1 (2851) + 10% (Medusa Thinner) (By Volume)
                    Clear 3888 = 4 (3888) : 1 (3880) : 1 (Medusa Thinner) (By Volume)
                    EOT,
            ],
            [
                'idjudul' => '11',
                'subjudul'  => 'Pengaplikasian',
                'isi' => <<<EOT
                    Clear 1200s / 2850 = Aplikasi 1 coat medium dengan flash off 5 menit dan dilanjutkan 1 coat wetcoat / fullcoat
                    Clear 3888 = Aplikasi 1 coat medium langsung dilanjutkan 1 coat wetcoat / fullcoat tanpa flash off
                    EOT,
            ],






            // [
            //     'idjudul' => '',
            //     'subjudul'  => '',
            //     'isi' => <<<EOT
                    
            //         EOT,
            // ],
         
        ];

        foreach ($dinfoproduk as $d) {
            Detailinfoproduk::create($d);
        }
    }
}
