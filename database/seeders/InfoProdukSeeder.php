<?php

namespace Database\Seeders;

use App\Models\Infoproduk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InfoProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $judul = [
            [
                'image' => 'import/assets/img/produk/mddgr.jpg',
                'judul' => 'Medusa Degreaser',
                'keterangan' => 'Solvent Hydrocarbon (Organik Solvent)',
                'deskripsi' => 'Degreaser adalah material yang digunakan untuk menghilangkan lemak, minyak, dan kotoran yang menempel pada permukaan.',
                'tds' => ''
            ],
            [
                'image' => 'import/assets/img/produk/1kplasticprimer.png',
                'judul' => '1K Plastic Primer',
                'keterangan' => 'Cepat kering dan transparan',
                'deskripsi' => 'Plastic primer adalah jenis cat dasar atau lapisan dasar yang dirancang khusus untuk digunakan pada permukaan plastik.',
                'tds' => 'pdfs/TDS 6666 PP PRIMER Medusa.pdf'
            ],
            [
                'image' => 'import/assets/img/produk/epoxye58.jpg',
                'judul' => 'Epoxy Primer Filler Grey E58',
                'keterangan' => 'Primer Epoxy 2 komponen, Chromate Free',
                'deskripsi' => 'Epoxy primer adalah lapisan dasar yang menggunakan bahan dasar epoxy untuk memberikan adhesi kuat, perlindungan terhadap korosi, dan kekuatan mekanis pada berbagai substrat sebelum pengaplikasian lapisan cat.',
                'tds' => 'pdfs/TDS E58  00096 Epoxy Primer Filler Medusa.pdf'
            ],
            [
                'image' => 'import/assets/img/produk/dempul3545b.jpg',
                'judul' => 'Medusa Dempul BPO 3545B',
                'keterangan' => <<<EOT
                    Modified Polyester Polymer dengan BPO sebagai hardener
                    Dempul 2 komponen, Halus dan tidak porus, Mudah digunakan
                    Cepat kering, dan mudah diamplas.
                    EOT,
                'deskripsi' => 'Dempul adalah bahan yang digunakan untuk mengisi dan meratakan permukaan yang tidak rata atau berlubang sebelum proses pengecatan ulang atau refinishing.',
                'tds' => ''
            ],
            [
                'image' => 'import/assets/img/produk/2kprimersurfacer.jpg',
                'judul' => '2K Productive Primer 6116',
                'keterangan' => 'High solid surfacer 2-Component hydroxy acrylic resins, Bisa difungsikan sebagai NON SANDING, Bisa difungsikan sebagai VALUE SHADE, Mudah diaplikasikan, mudah diamplas, cepat kering',
                'deskripsi' => 'Surfacer adalah jenis cat dasar yang digunakan untuk mengisi dan meratakan permukaan dengan mengisi kecacatan kecil dan menghilangkan cacat permukaan seperti goresan atau bercak, memberikan lapisan yang halus dan siap cat untuk hasil pengecatan yang lebih baik dan tahan lama.',
                'tds' => 'pdfs/TDS 6116 - 2K productive Primer Medusa.pdf'
            ],
            [
                'image' => 'import/assets/img/produk/binder.png',
                'judul' => 'Binder',
                'keterangan' => <<<EOT
                    Digunakan untuk warna solid single layer (Solid 2 komponen)
                    Mempunyai gloss dan durability yang tinggi serta memberikan flow yang bagus
                    EOT,
                'deskripsi' => 'Binder atau pengikat adalah komponen utama yang berfungsi untuk mengikat partikel-partikel pigmen dan bahan pengisi bersama-sama setelah pengeringan, membentuk lapisan yang padat, tahan terhadap cuaca, dan memberikan daya tahan terhadap abrasi dan korosi.',
                'tds' => ''
            ],
            [
                'image' => 'import/assets/img/produk/thinnerpu.jpg',
                'judul' => 'Medusa Thinner',
                'keterangan' => 'Senyawa organik solvent',
                'deskripsi' => 'Thinner adalah bahan kimia yang digunakan untuk mencairkan atau melarutkan cat, sealer, atau pelapis lainnya agar lebih mudah diaplikasikan dengan spray gun atau alat aplikator lainnya.',
                'tds' => ''
            ],
            [
                'image' => 'import/assets/img/produk/basecoat.jpg',
                'judul' => 'Basecoat',
                'keterangan' => <<<EOT
                    Performa warna yang memuaskan, Mudah proses penyesuaian warna
                    Mudah aplikasinya, Daya tutup yang sangat baik, Rendah konsumsi
                    EOT,
                'deskripsi' => 'Basecoat adalah lapisan cat yang memberikan warna dan efek estetika pada kendaraan.',
                'tds' => 'pdfs/MD 1K - BASECOAT.pdf'
            ],
            [
                'image' => 'import/assets/img/produk/clearcoatms1200.jpg',
                'judul' => 'Clearcoat MS 1200s',
                'keterangan' => '',
                'deskripsi' => 'Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.',
                'tds' => 'pdfs/1200S - Clearcoat 2-1.pdf'
            ],
            [
                'image' => 'import/assets/img/produk/clearcoaths2850.jpg',
                'judul' => 'Clearcoat HS 2850',
                'keterangan' => '',
                'deskripsi' => 'Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.',
                'tds' => 'pdfs/2850 S - Super High Gloss Clear.pdf'
            ],
            [
                'image' => 'import/assets/img/produk/clearcoatsfd3888.jpg',
                'judul' => 'Clearcoat Super Fast Dry 3888',
                'keterangan' => '',
                'deskripsi' => 'Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.',
                'tds' => ''
            ],

        ];

        foreach ($judul as $judul) {
            Infoproduk::create($judul);
        }
    
    }
}
