<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Mentor Bootstrap Template</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <!--bawah ini icon tombol tambah hehe-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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

  <style>
    .header-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px; /* Menambahkan margin bawah agar terlihat lebih baik */
    }
    .header-container h2 {
        margin: 0; /* Menghapus margin bawaan pada h2 */
    }
    .search-container {
        width: 200px;
        padding: 5px;
        font-size: 14px;
    }
    </style>

  <main class="main">
<body>
    <div class="containertable">
        <div class="header-container">
            <h2>Data Formula</h2>
            <input class="search-container" type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari...">
        </div>
        <div>
          <a method="GET" href="{{ route('formula.create') }}" class="btn btn-success mb-0 btn-small">
              <i class="fas fa-plus"></i> Tambah Formula
          </a>
      </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pembuat</th>
                    <th>Kode Warna</th>
                    <th>Warna</th>
                    <th>Mobil</th>
                    <th>Var</th>
                    <th>Updated</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($formulas as $index => $formula)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $formula->user->name }}</td>
                    <td>{{ $formula->warna->kode_warna }}</td>
                    <td>{{ $formula->warna->nama_warna }}</td>
                    <td>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</td>
                    <td>{{ $formula->varian }}</td>
                    <td>{{ $formula->updated_at }}</td>
                    <td>
                      <a href="{{ route('lihatdata', ['id' => $formula->id]) }}" class="btn btn-primary btn-small">Lihat</a>
                      <button class="btn btn-danger btn-small" onclick="confirmDelete({{ $formula->id }})">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <script>
    function searchTable() {
        // Mendapatkan nilai input
        var input = document.getElementById("searchInput").value.toUpperCase();
        // Mendapatkan tabel dan barisnya
        var table = document.querySelector(".styled-table");
        var rows = table.getElementsByTagName("tr");
        
        // Loop melalui semua baris dan sembunyikan yang tidak cocok
        for (var i = 1; i < rows.length; i++) {
            var cells = rows[i].getElementsByTagName("td");
            var found = false;
            
            // Loop melalui sel di baris
            for (var j = 0; j < cells.length; j++) {
                var cell = cells[j];
                if (cell) {
                    var textValue = cell.textContent || cell.innerText;
                    if (textValue.toUpperCase().indexOf(input) > -1) {
                        found = true;
                        break;
                    }
                }
            }
            
            // Tampilkan atau sembunyikan baris berdasarkan pencocokan
            if (found) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }
    </script>
    <script>
      function confirmDelete(id) {
          if (confirm("Apakah anda yakin untuk menghapus ini?")) {
              // Mengarahkan ke route untuk menghapus data
              window.location.href = "/hapusdata/" + id;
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
  </main>