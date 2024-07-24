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
    <section id="about" class="about section">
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
                      <td>Tahun (formula)</td>
                      <td>:</td>
                      <td>{{ $formula->tahunformula }}</td>
                  </tr>
                </tbody>
            </table>

            <!-- Tab Navigation -->
            <ul class="nav nav-tabs mt-2" id="myTab" role="tablist">
                @foreach($groupedDetails as $idcoat => $details)
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $idcoat ?? 'null' }}" data-bs-toggle="tab" href="#content-{{ $idcoat ?? 'null' }}" role="tab" aria-controls="content-{{ $idcoat ?? 'null' }}" aria-selected="true">
                            @if(is_null($idcoat)) No Coat @elseif($idcoat == 1) Lapisan 1 @elseif($idcoat == 2) Lapisan 2 @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="myTabContent">
                @foreach($groupedDetails as $idcoat => $details)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="content-{{ $idcoat ?? 'null' }}" role="tabpanel" aria-labelledby="tab-{{ $idcoat ?? 'null' }}">
                        <table class="styled-table">
                            <thead>
                                <tr>
                                    <th>Komponen</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($details as $detail)
                                    <tr>
                                        <td>{{ $detail->produk->kode_produk }} ({{ optional($detail->coat)->jeniscoat }})</td>
                                        <td>{{ number_format($detail->jumlahdlmgr, 2, ',', '.') }} gr</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>

            <form action="{{ url('/formula/' . $id) }}" method="GET" onsubmit="return formatInput()">
              <div class="input-group">
                  <label for="amount">Masukkan jumlah yang diinginkan</label>
                  <input type="text" id="amount" name="amount" placeholder="Masukkan jumlah" autocomplete="off" required value="{{ request('amount') }}">
                  
                  <select id="unit" name="unit" required>
                      <option value="" disabled {{ request('unit') ? '' : 'selected' }}>Pilih satuan</option>
                      <option value="liter" {{ request('unit') == 'liter' ? 'selected' : '' }}>Liter</option>
                      <option value="gram" {{ request('unit') == 'gram' ? 'selected' : '' }}>Gram</option>
                  </select>
                  
                  <!-- Tambahkan input tersembunyi untuk layer -->
                  <input type="hidden" name="layer" value="{{ request('layer') ?? 'undercoat' }}">
                  
                  <button type="submit">Go</button>
              </div>
          </form>
        </div>

        <script>
            function formatInput() {
                var amountInput = document.getElementById('amount');
                amountInput.value = amountInput.value.replace(',', '.');
                return true;
            }
        </script>

        <script>
            window.addEventListener('pageshow', function(event) {
                if (event.persisted || (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD)) {
                    window.location.href = "{{ route('formula.search.results') }}?query={{ session('search_query') }}";
                }
            });
        </script>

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
  
  </body>
</body>
