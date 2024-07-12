<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Mentor Bootstrap Template</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <!-- Tambahkan jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Tambahkan Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Tambahkan Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link href="{{ asset('import/assets/img/mdsnobg.png') }}" rel="icon">
  <link href="{{ asset('import/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Contoh menambahkan file CSS Select2 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />

  <!-- Contoh menambahkan file JavaScript Select2 -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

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
<style>
    .select2-container {
    width: 100%;
}

.select2-selection {
    border: 1px solid #ccc;
    border-radius: 4px;
    height: 36px;
}

.select2-selection__arrow {
    height: 34px;
}
</style>
  <main class="main">
    <div class="containertable">
        <h2>Tambah Formula</h2>
        
        <form method="POST" action="{{ route('formula.store') }}">
          @csrf
      
          <!-- Field untuk warna -->
          <label for="idwarna">Warna:</label>
          <select name="idwarna" id="idwarna" class="form-control">
              <option></option> <!-- Opsi kosong untuk placeholder -->
              @foreach ($warnas as $warna)
                  <option value="{{ $warna->id }}">{{ $warna->nama_warna }} ({{ $warna->kode_warna }})</option>
              @endforeach
          </select>
      
          <!-- Field untuk mobil -->
          <label for="idmobil">Mobil:</label>
          <select name="idmobil" id="idmobil" class="form-control">
              <option></option> <!-- Opsi kosong untuk placeholder -->
              @foreach ($mobils as $mobil)
                  <option value="{{ $mobil->id }}">{{ $mobil->merek }} {{ $mobil->model }} {{ $mobil->tahun }}</option>
              @endforeach
          </select>
          <br></br>
          <button type="submit" class="btn btn-primary">Submit</button>
      </form>
      <div style="margin-top: 10px" class="">
        <h6>warna atau mobil belum ada pada opsi pilihan?</h6>
      </div>
      <div style="margin-top: 10px;">
        <a href="{{ route('warna.create') }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Warna Baru
        </a>
      </div>
      <div style="margin-top: 10px;">
        <a href="{{ route('mobil.create') }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Mobil
        </a>
      </div>

    <script>
      $(document).ready(function() {
          $('#idwarna').select2({
              placeholder: 'Pilih warna',
              allowClear: true,
              dropdownAutoWidth: true,
              width: '100%'
          });
  
          $('#idmobil').select2({
              placeholder: 'Pilih mobil',
              allowClear: true,
              dropdownAutoWidth: true,
              width: '100%'
          });
      });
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
  </main>
</body>
  