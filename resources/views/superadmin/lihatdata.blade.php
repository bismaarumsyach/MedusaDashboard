<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Color Guidance</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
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
                      <button type="button" class="btn btn-success mt-2 btn-small" data-toggle="modal" data-target="#addDetailModal" data-idformula="{{ $formula->id }}">
                        <i class="fas fa-plus"></i> Tambah Komponen
                    </button>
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

    <!-- Modal -->
<div class="modal fade" id="addDetailModal" tabindex="-1" aria-labelledby="addDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addDetailModalLabel">Tambah Komponen</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addDetailForm" action="{{ route('tambahkomponen') }}" method="POST">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="idformula" value="{{ $formula->id }}">
          <div class="mb-3">
            <label for="kode_produk" class="form-label">Kode Produk</label>
            <select class="form-select" id="kode_produk" name="kode_produk" required>
                <option selected disabled>Pilih Kode Produk</option>
                @foreach ($produk as $produkItem)
                    <option value="{{ $produkItem->kode_produk }}">{{ $produkItem->kode_produk }}</option>
                @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="idcoat" class="form-label">ID Coat</label>
            <select class="form-select" id="idcoat" name="idcoat">
                <option selected disabled>Pilih ID Coat (Opsional)</option>
                @foreach ($coats as $coat)
                    <option value="{{ $coat->id }}">{{ $coat->jeniscoat }}</option>
                @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="jumlahdlmgr" class="form-label">Jumlah (gram)</label>
            <input type="text" class="form-control" id="jumlahdlmgr" name="jumlahdlmgr" required pattern="\d+([.,]\d{1,2})?" title="Gunakan angka desimal dengan tanda koma atau titik">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('jumlahdlmgr').addEventListener('input', function (event) {
    let value = event.target.value.replace(',', '.'); // Gantikan koma dengan titik
    event.target.value = value;
});
</script>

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