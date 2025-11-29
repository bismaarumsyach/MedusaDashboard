<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>@yield('title', 'Colour Guidance')</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

   <!-- buat tombol tambah komponen lihatdata -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  

  <!-- Tambahkan Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <!-- Tambahkan Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <!-- Favicons -->
  <link href="{{ asset('import/assets/img/mds1nobg.png') }}" rel="icon">
  <link href="{{ asset('import/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('import/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('import/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('import/assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ Auth::user()->isSuperAdmin() ? '/superadmin' : '/admin' }}" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('import/assets/img/mds1nobg.png') }}" alt="">
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ Auth::user()->isSuperAdmin() ? '/superadmin' : '/admin' }}">Home<br></a></li>
                <li><a href="/formula{{ Auth::user()->isSuperAdmin() ? '' : 'A' }}">Search</a></li>
                
                @if(Auth::user()->isSuperAdmin())
                    <li class="dropdown">
                        <a><span>Data</span><i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="/dataformula">Data Formula</a></li>
                            <li><a href="/datawarna">Data Warna</a></li>
                            <li><a href="/datamobil">Data Mobil</a></li>
                            <li><a href="/dataproduk">Data Produk</a></li>
                            <li><a href="/dataakun">Data Akun</a></li>
                            <li><a href="/datarasioauxiliary">Data Rasio</a></li>
                            <li><a href="/dataartikel">Data Artikel</a></li>
                        </ul>
                    </li>
                    <li><a href="/validasi">Validation</a></li>
                    <li><a href="/katalog">Article</a></li>
                    <li><a href="/auxiliary">Ready Mix</a></li>
                @else
                    <li><a href="/katalog">Article</a></li>
                    <li><a href="/auxiliaryA">Auxiliary Material</a></li>
                @endif
                
                <li><a href="/myownformula{{ Auth::user()->isSuperAdmin() ? '' : 'A' }}">My Own Formula</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="/logout">Logout</a>

    </div>
</header>

  <main class="main">
    @yield('content')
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
  @yield('scripts')
</body>

<footer>
<div class="container copyright text-center mt-4">
  <p>©<strong class="px-1 sitename">PT Padma Indah Prima Perkasa</strong> </p>
</div>
</footer>

</html>
