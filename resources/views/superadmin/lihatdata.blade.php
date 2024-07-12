<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Mentor Bootstrap Template</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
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


      <!-- About Section -->
<section id="about" class="about section">
  <body>
    <div class="containertable">
        <h1>Data Detail Formula</h1>
        <table>
          <tbody>
                  <tr>
                    <td>Warna</td>
                    <td>:</td>
                    <td>{{ $formula->warna->nama_warna }} ({{ $formula->warna->kode_warna }})</td>
                  </tr>
                  <tr>
                      <td>Mobil</td>
                      <td>:</td>
                      <td>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</td>
                  </tr>
                  <tr>
                    <td>Varian</td>
                    <td>:</td>
                    <td>{{ $formula->varian }}</td>
                  </tr>
                  <tr>
                    <td>
                        <a href="" class="btn btn-success mt-2 btn-small">
                            <i class="fas fa-plus"></i> Tambah Komponen
                        </a>
                    </td>
                  </tr>
                  
          </tbody>
      </table>
        <table class="styled-table">
          <thead>
              <tr>
                  <th>Komponen</th>
                  <th>Jumlah</th>
                  <th>Aksi</th>
              </tr>
          </thead>
          <tbody>
              @foreach($detailFormula as $detail)
                  <tr>
                      <td>{{ $detail->produk->kode_produk }} ({{ optional($detail->coat)->jeniscoat }})</td>
                      <td>{{ number_format($detail->jumlahdlmgr, 2, ',', '.') }} gr</td>
                      <td>
                        <button 
                        class="btn btn-danger btn-small" onclick="confirmDelete({{ $detail->idformula }},'{{ $detail->kode_produk }}')">Hapus
                         </button>
                      </td>
                  </tr>
              @endforeach
          </tbody>
      </table>  

    </div>

    <script>
        function confirmDelete(idformula, kode_produk) {
            if (confirm("Apakah anda yakin untuk menghapus ini?")) {
                // Kirim permintaan penghapusan melalui form tersembunyi
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = "/hapusdetailformula"; // Sesuaikan dengan rute penghapusan

                var token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = '{{ csrf_token() }}'; // Laravel CSRF Token

                var idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'idformula';
                idInput.value = idformula;

                var kodeInput = document.createElement('input');
                kodeInput.type = 'hidden';
                kodeInput.name = 'kode_produk';
                kodeInput.value = kode_produk;

                form.appendChild(token);
                form.appendChild(idInput);
                form.appendChild(kodeInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
  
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
</section>





  </main>