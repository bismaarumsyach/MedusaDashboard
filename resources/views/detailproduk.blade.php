<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Mentor Bootstrap Template</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('import/assets/img/mdsnobg.png') }}" rel="icon">
  <link href="{{ asset('import/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('import/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('import/assets/css/main.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Mentor
  * Template URL: https://bootstrapmade.com/mentor-free-education-bootstrap-theme/
  * Updated: Jun 14 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="/superadmin" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="{{ asset('import/assets/img/mdsnobg.png') }}" alt="" style="width: 140px; height: auto;">

        <!--<h1 class="sitename">Mentor</h1> > -->
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/superadmin" class="active">Home<br></a></li>
          <li><a href="/data">Data</a></li>
          <li><a href="courses.html">Courses</a></li>
          <li><a href="trainers.html">Trainers</a></li>
          <li><a href="events.html">Events</a></li>
          <li><a href="pricing.html">Pricing</a></li>
          <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="/logout">Logout</a>

    </div>
  </header>

  <main class="main">
    <div class="container">
        <div class="row gy-4">
          <div class="col-lg-12">
        @if($param == '1')
        <div>
            <h1>Medusa Degreaser</h1>
            <p>Solvent Hydrocarbon (Organik Solvent)</p>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Material ini disiapkan untuk membersihkan permukaan, menghilangkan lemak, silikon dan kotoran yang tidak larut dengan air sebelum pengecatan primer dan top coat.</li>
                    <li>Degreaser Medusa digunakan setelah pengamplasan.</li>
                </ul>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <h4>Tools</h4>
                <ul>
                    <li>Kain lap bersih yang bisa menyerap solvent (kain katun, kimtek)</li>
                    <li>Spray gun atau alat semprot manual (alat semprot untuk tanaman dll)</li>
                </ul>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Blowing atau tiup dengan air gun terlebih dahulu, untuk membersihkan debu halus atau kotoran yang menyebabkan baret pada waktu pengelapan.</li>
                    <li>Aplikasi menggunakan 2 kain lap bersih (kain katun):
                        <ul>
                            <li>Kain lap pertama dibasahi dengan degreaser / panel terlebih dahulu di semprot dengan alat semprot yang berisi degreaser untuk melarutkan kotoran (kontaminan).</li>
                            <li>Lap kedua mengangkat kotoran dan mengeringkan (Wipe on Wipe off).</li>
                        </ul>
                    </li>
                    <li>Jangan biarkan degreaser kering dengan sendirinya.</li>
                </ol>
            </div>
        </div>
        @elseif($param == '2')
        <div>
            <h1>1K Plastic Primer</h1>
            <p>Cepat kering dan transparan</p>
    
            <div>
                <h2>Fungsi</h2>
                <p>Memberikan daya lekat dari substrates plastic (tipe thermoplastic) terhadap topcoat di atasnya.</p>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Cuci panel dengan air sabun / detergent</li>
                    <li>Keringkan dan panaskan +/- 10 menit dengan panas sekitar 60 derajat</li>
                    <li>Amplas menggunakan scotbright abu-abu atau amplas grid 1000/1500</li>
                    <li>Di blow dan degreaser kemudian di tack rag</li>
                    <li>Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle1,3-1,4 (gravity spray gun)</li>
                    <li>Pressure gauge</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>RFU (Ready For Use)</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Aplikasi 1 lapis medium</li>
                    <li>Flash off 15-30 menit sebelum di aplikasi topcoat</li>
                </ol>
            </div>
    
            <div>
                <p><strong>Tidak di sarankan untuk dilapisi dempul diatasnya</strong></p>
            </div>
        </div>
        @elseif($param == '3')
        <div>
            <h1>Epoxy Primer Filler Grey E58</h1>
            <p>Primer Epoxy 2 komponen, Chromate Free</p>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Memiliki ketahanan karat yang baik</li>
                    <li>Memberikan daya rekat yang baik</li>
                    <li>Substrates: Bare Steel, Aluminium, Galvanised Steel</li>
                    <li>Cocok juga untuk industri</li>
                </ul>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Degreasing dan derusting</li>
                    <li>Sanding, blowing, degreaser dan tack rag</li>
                    <li>Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle 1,4-1,6 (Gravity Spray gun)</li>
                    <li>Pressure gauge</li>
                    <li>Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama</li>
                    <li>Penggaris</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>5 (E 58 ) : 1 (H 58 ) : 2 (Medusa Thinner) (By Volume)</p>
                <p>5 Epoxy : 1 Hardener : 2 Thinner</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Aplikasi 2 lapis</li>
                    <li>Flash off antar lapisan 3 menit</li>
                    <li>Recoating</li>
                    <ul>
                        <li>Air dry 25 menit sebelum di topcoat 2K Productive Primer 6116</li>
                        <li>Air dry 60 menit sebelum dilapisi dempul BPO Medusa 3545B</li>
                    </ul>
                </ol>
            </div>
    
        </div>
        @elseif($param == '4')
        <div>
            <h1>Medusa Dempul BPO 3545B</h1>
            <p>
            Modified Polyester Polymer dengan BPO sebagai hardener, 
            Dempul 2 komponen, Halus dan tidak porus, 
            Mudah digunakan, cepat kering, dan mudah diamplas, 
            </p>
            
    
            <div>
                <h2>Fungsi</h2>
                <p>Untuk mengembalikan bentuk substrates seperti Bare Steel, Aluminium, dan Galvanised Steel.</p>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Dilakukan pengamplasan dan Feather Edging untuk panel yang luka</li>
                    <li>Blowing, degreaser dan tack rag (kain lap khusus untuk mengangkat debu dan kotoran)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Kape dan fleksibel kape</li>
                    <li>Jidar (Spreader)</li>
                    <li>Blok pengamplas</li>
                    <li>Single action, Double action, Orbitol Sander</li>
                    <li>Amplas grade P80, P120, P220/240, P320/400</li>
                    <li>Air gun (pistol udara)</li>
                    <li>Ruka – ruka</li>
                    <li>Timbangan</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>100 (3545B) : 2-3 (Hardener) (By Weight)</p>
                <p>100 Gr Dempul : 2-3 Gr Hardener</p>
                <p>Pastikan mixing ratio harus sesuai TDS</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Aplikasi jangan langsung tebal / step by step, maksimum ketebalan 3 milimeter</li>
                    <li>Gunakan fleksibel Kape untuk area melengkung atau bulat, gunakan masking tape terlebih dahulu secara bertahap suapaya tidak merubah garis karakter atau nat</li>
                    <li>Dempul harus di aplikasikan di atas permukaan yang di sanding</li>
                    <li>Penggunaan jidar hanya untuk memastikan kerataan dempul di area yang rata</li>
                    <li>Pastikan pengamplasan dempul setelah kering 15-20 menit (Indikasi pengeringan dempul diliat dari area tepi yang paling tipis)</li>
                </ol>
            </div>
        </div>
        @elseif($param == '5')
        <div>
            <h1>2K Productive Primer 6116</h1>
            <p>
            High solid surfacer 2-Component hydroxy acrylic resins, 
            Bisa difungsikan sebagai NON SANDING, 
            Bisa difungsikan sebagai VALUE SHADE, 
            Mudah diaplikasikan, mudah diamplas, cepat kering
            </p>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Untuk meratakan permukaan (mengisi lubang-lubang jarum dan baret halus)</li>
                    <li>Mencegah absorb terhadap topcoat</li>
                    <li>Untuk menambah daya lekat terhadap undercoat dan topcoat</li>
                    <li>Menaikan produktivitas</li>
                </ul>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Pastikan permukaan dempul sudah sempurna (dempul sudah dalam kondisi kering sempurna, pengamplasan terakhir menggunakan grade 400, permukan rata)</li>
                    <li>Blowing, degreaser dan tack rag (kain lap khusus untuk mengangkat debu dan kotoran)</li>
                    <li>Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle 1,4-1,6 (Gravity Spray gun)</li>
                    <li>Pressure gauge</li>
                    <li>Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama</li>
                    <li>Penggaris</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio Sanding</h2>
                <p>5 (6116 Cs1/ Cs 2/ Cs 3) : 1 (6111) : 2 (Medusa Thinner)</p>
                <p>5 Surfacer : 1 Hardner : 2 Thinner</p>
            </div>
    
            <div>
                <h2>Mixing Ratio Non Sanding</h2>
                <p>5 (6116 Cs1/ Cs 2/ Cs 3) : 1 (6111) : 2,5 (Medusa NS Reducer)</p>
                <p>5 Surfacer : 1 Hardner : 2,5 NS Reducer</p>
            </div>
        </div>
        @elseif($param == '6')
        <div>
            <h1>Binder</h1>
            <p>
            Digunakan untuk warna solid single layer (Solid 2 komponen), 
            Mempunyai gloss dan durability yang tinggi serta memberikan flow yang bagus
            </p>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Sebagai binder yang ditambahkan ke dalam semua pasta.</li>
                </ul>
            </div>
        </div>
        @elseif($param == '7')
        <div>
            <h1>Medusa Thinner</h1>
            <p>Senyawa organik solvent</p>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Cocok sebagai pengencer dan pelarut produk Medusa.</li>
                </ul>
            </div>
        </div>
        @elseif($param == '8')
        <div>
            <h1>Medusa Basecoat</h1>
            <p>
            Performa warna yang memuaskan, 
            Mudah proses penyesuaian warna, 
            Mudah aplikasinya, 
            Daya tutup yang sangat baik, 
            Rendah konsumsi
            </p>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Memberikan warna dan memberi daya tutup.</li>
                </ul>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Pastikan panel sudah di amplas menggunakan grade P600-P800</li>
                    <li>Blowing, degreaser, dan tack rag (kain lap khusus untuk mengangkat debu dan kotoran)</li>
                    <li>Setting spray gun (Pressure 1,8-2,0 Bar / Fluid delivery disesuaikan)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)</li>
                    <li>Pressure gauge</li>
                    <li>Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama</li>
                    <li>Penggaris</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>1 (Medusa Basecoat) : 1 (Medusa Thinner) (By Volume)</p>
                <p>1 Basecoat : 1 Thinner</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Aplikasi 2 coat medium dengan flash off 1-3 menit dan dilanjutkan 1 coat dropcoat / motling correction (khusus untuk warna metalik dan pearl)</li>
                    <li>Untuk warna solid, aplikasi 1 coat dropcoat langsung 1 coat medium dan flash off sekitar 1-3 menit selanjutnya wetcoat</li>
                </ol>
            </div>
        </div>
        @elseif($param == '9')
        <div>
            <h1>Clearcoat MS 1200s</h1>
            <div>
                <h2>Informasi Umum</h2>
                <ul>
                    <li>Clear 2 komponen Acrylic Urethane</li>
                    <li>Mudah diaplikasi</li>
                    <li>Cepat Kering</li>
                    <li>Dapat digunakan untuk spot repair, panel repair dan overall repair</li>
                    <li>Memiliki ketahanan cuaca yang baik</li>
                    <li>Halus dan Hi gloss</li>
                    <li>Oven / Bake 30 menit, 60 derajat celcius</li>
                </ul>
            </div>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <p>Memproteksi basecoat.</p>
                    <p>Mendapatkan performance yang halus, mengkilat dan licin.</p>
                </ul>
            </div>

            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Pastikan basecoat kering</li>
                    <li>Tack rag (kain lap untuk membersihkan debu)</li>
                    <li>Setting spray gun (Pressure disesuaikan sesuai detail masing-masing clearcoat)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)</li>
                    <li>Pressure gauge</li>
                    <li>Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama</li>
                    <li>Penggaris</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>Clear 1200s = 2 (1200s) : 1 (1201s) + 10% (Medusa Thinner) (By Volume)</p>
                <p>Clear 2850 = 2 (2850) : 1 (2851) + 10% (Medusa Thinner) (By Volume)</p>
                <p>Clear 3888 = 4 (3888) : 1 (3880) : 1 (Medusa Thinner) (By Volume)</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Clear 1200s / 2850 = Aplikasi 1 coat medium dengan flash off 5 menit dan dilanjutkan 1 coat wetcoat / fullcoat</li>
                    <li>Clear 3888 = Aplikasi 1 coat medium langsung dilanjutkan 1 coat wetcoat / fullcoat tanpa flash off</li>
                </ol>
            </div>
    
            
        </div>
        @elseif($param == '10')
        <div>
            <h1>Clearcoat HS 2850</h1>
            <div>
                <h2>Informasi Umum</h2>
                <ul>
                    <li>Clear 2 komponen Acrylic Urethane</li>
                    <li>Mudah diaplikasi</li>
                    <li>Cepat Kering</li>
                    <li>Dapat digunakan untuk spot repair, panel repair dan overall repair</li>
                    <li>Memiliki ketahanan cuaca yang baik</li>
                    <li>Halus dan Hi gloss</li>
                    <li>Oven / Bake 30 menit, 60 derajat celcius</li>
                </ul>
            </div>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Memproteksi basecoat.</li>
                    <li>Mendapatkan performance yang halus, mengkilat dan licin.</li>
                </ul>
            </div>

            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Pastikan basecoat kering</li>
                    <li>Tack rag (kain lap untuk membersihkan debu)</li>
                    <li>Setting spray gun (Pressure disesuaikan sesuai detail masing-masing clearcoat)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)</li>
                    <li>Pressure gauge</li>
                    <li>Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama</li>
                    <li>Penggaris</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>Clear 1200s = 2 (1200s) : 1 (1201s) + 10% (Medusa Thinner) (By Volume)</p>
                <p>Clear 2850 = 2 (2850) : 1 (2851) + 10% (Medusa Thinner) (By Volume)</p>
                <p>Clear 3888 = 4 (3888) : 1 (3880) : 1 (Medusa Thinner) (By Volume)</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Clear 1200s / 2850 = Aplikasi 1 coat medium dengan flash off 5 menit dan dilanjutkan 1 coat wetcoat / fullcoat</li>
                    <li>Clear 3888 = Aplikasi 1 coat medium langsung dilanjutkan 1 coat wetcoat / fullcoat tanpa flash off</li>
                </ol>
            </div>
    
            
        </div>
        @elseif($param == '11')
        <div>
            <h1>Clearcoat Super Fast Dry 3888</h1>

            <div>
                <h2>Informasi Umum</h2>
                <ul>
                    <li>Clear 2 komponen Acrylic Urethane</li>
                    <li>Mudah diaplikasi</li>
                    <li>Cepat Kering</li>
                    <li>Dapat digunakan untuk spot repair, panel repair dan overall repair</li>
                    <li>Memiliki ketahanan cuaca yang baik</li>
                    <li>Halus dan Hi gloss</li>
                    <li>Air dry 20 menit (Disarankan untuk tidak di oven)</li>
                </ul>
            </div>
    
            <div>
                <h2>Fungsi</h2>
                <ul>
                    <li>Memproteksi basecoat.</p>
                    <li>Mendapatkan performance yang halus, mengkilat dan licin.</li>
                </ul>
            </div>
    
            <div>
                <h2>Persiapan Sebelum Aplikasi</h2>
                <ul>
                    <li>Pastikan basecoat kering</li>
                    <li>Tack rag (kain lap untuk membersihkan debu)</li>
                    <li>Setting spray gun (Pressure disesuaikan sesuai detail masing-masing clearcoat)</li>
                </ul>
            </div>
    
            <div>
                <h4>Tools</h4>
                <ul>
                    <li>Spray gun ukuran nozle 1,3-1,4 (Gravity Spray gun)</li>
                    <li>Pressure gauge</li>
                    <li>Timbangan / gelas ukur / kaleng kosong dengan dasar dan permukaan yang diameternya sama</li>
                    <li>Penggaris</li>
                </ul>
            </div>
    
            <div>
                <h2>Mixing Ratio</h2>
                <p>Clear 1200s = 2 (1200s) : 1 (1201s) + 10% (Medusa Thinner) (By Volume)</p>
                <p>Clear 2850 = 2 (2850) : 1 (2851) + 10% (Medusa Thinner) (By Volume)</p>
                <p>Clear 3888 = 4 (3888) : 1 (3880) : 1 (Medusa Thinner) (By Volume)</p>
            </div>
    
            <div>
                <h2>Pengaplikasian</h2>
                <ol>
                    <li>Clear 1200s / 2850 = Aplikasi 1 coat medium dengan flash off 5 menit dan dilanjutkan 1 coat wetcoat / fullcoat</li>
                    <li>Clear 3888 = Aplikasi 1 coat medium langsung dilanjutkan 1 coat wetcoat / fullcoat tanpa flash off</li>
                </ol>
            </div>
        </div>
        @else
            <h2>Produk tidak ditemukan</h2>
        @endif
          </div>
        </div>
    </div>

  </main>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('import/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('import/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('import/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('import/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('import/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('import/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('import/assets/js/main.js') }}"></script>

</body>

</html>