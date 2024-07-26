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
          <li><a href="/produk">Product</a></li>
          <li><a href="trainers.html">Anciliary Material</a></li>
          <li><a href="events.html">My Own Formula</a></li>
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
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-12">
          <h2>Search Formulas</h2>
          <!-- Form pencarian menggunakan input teks -->
<form action="{{ route('formula.search.results') }}" method="GET" class="search01" autocomplete="off">
  <input type="text" name="query" id="searchTerm" class="searchTerm01" placeholder="Masukkan yang anda cari" value="{{ request('query') }}">
  <button type="submit" class="searchButton01">
      <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
  </button>
</form>

<!-- Form pencarian menggunakan dropdown -->
<form action="{{ route('formula.search.results') }}" method="GET" class="search02 mt-3" autocomplete="off">
  <select name="merek" id="merek">
      <option value="">Pilih Merek</option>
      @foreach($mereks as $merek)
          <option value="{{ $merek->merek }}" {{ (request('merek') == $merek->merek) ? 'selected' : '' }}>{{ $merek->merek }}</option>
      @endforeach
  </select>
  
  <select name="model" id="model">
      <option value="">Pilih Model</option>
      <!-- Options akan diisi oleh JavaScript -->
  </select>

  <select name="kelompokwarna" id="kelompokwarna">
      <option value="">Pilih Kelompok Warna</option>
      @foreach($kelompokwarnas as $kelompokwarna)
          <option value="{{ $kelompokwarna->kelompokwarna }}" {{ (request('kelompokwarna') == $kelompokwarna->kelompokwarna) ? 'selected' : '' }}>{{ $kelompokwarna->kelompokwarna }}</option>
      @endforeach
  </select>
  
  <select name="tahun" id="tahun">
      <option value="">Pilih Tahun</option>
      @foreach($tahunformulas as $tahun)
          <option value="{{ $tahun->tahunformula }}" {{ (request('tahun') == $tahun->tahunformula) ? 'selected' : '' }}>{{ $tahun->tahunformula }}</option>
      @endforeach
  </select>

  <button type="submit" class="searchButton02">Cari</button>
</form>

<!-- Tampilkan hasil pencarian jika ada -->
@if(request()->has('query') && !empty(request()->input('query')) || request()->has('merek') || request()->has('model') || request()->has('kelompokwarna') || request()->has('tahun'))
  <h2>Search Results for Formulas</h2>
  <br></br>
  @if ($formulas->isEmpty())
      <p>No formulas found.</p>
  @else
      <div class="row gy-4" id="search-results">
          @foreach($formulas as $formula)
              <a class="search-item" href="{{ route('formula.open', ['id' => $formula->id, 'query' => request()->input('query')]) }}">
                  <p>{{ $formula->warna->kode_warna }} / {{ $formula->warna->nama_warna }} / {{ $formula->varian }}</p>
                  <p>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</p>
              </a>
          @endforeach
      </div>
  @endif
@endif

    <!-- JavaScript untuk mengisi kembali input pencarian dari LocalStorage -->
        </div>
      </div>
    </div>
    </section>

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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
        // Function to populate the model dropdown
        function populateModels(merek, selectedModel = '') {
            if (merek) {
                $.ajax({
                    url: '{{ route('get.models') }}',
                    type: 'GET',
                    data: {merek: merek},
                    dataType: 'json',
                    success: function(data) {
                        $('#model').empty();
                        $('#model').append('<option value="">Pilih Model</option>');
                        $.each(data, function(key, value) {
                            $('#model').append('<option value="'+ value +'"'+ (value === selectedModel ? ' selected' : '') +'>'+ value +'</option>');
                        });
                    }
                });
            } else {
                $('#model').empty();
                $('#model').append('<option value="">Pilih Model</option>');
            }
        }

        // On change event for the merek dropdown
        $('#merek').on('change', function() {
            var merek = $(this).val();
            populateModels(merek);
        });

        // On document ready, populate models if merek is already selected
        var selectedMerek = $('#merek').val();
        var selectedModel = '{{ request('model') }}'; // Get the selected model from the request (if available)
        if (selectedMerek) {
            populateModels(selectedMerek, selectedModel);
        }
    });
</script>

</body>

</html>