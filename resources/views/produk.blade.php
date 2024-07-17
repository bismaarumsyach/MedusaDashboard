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

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2></h2>
        <p>Our Products</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/mddgr.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=1') }}">Medusa Degreaser</a></h3>
                <p class="description">Degreaser adalah material yang digunakan untuk menghilangkan lemak, minyak, dan kotoran yang menempel pada permukaan.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/1kplasticprimer.png') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=2') }}">1K Plastic Primer</a></h3>
                <p class="description">Plastic primer adalah jenis cat dasar atau lapisan dasar yang dirancang khusus untuk digunakan pada permukaan plastik..</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/epoxye58.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=3') }}">Epoxy Primer Filler Grey E58</a></h3>
                <p class="description">Epoxy primer adalah lapisan dasar yang menggunakan bahan dasar epoxy untuk memberikan adhesi kuat, perlindungan terhadap korosi, dan kekuatan mekanis pada berbagai substrat sebelum pengaplikasian lapisan cat.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/dempul3545b.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=4') }}">Medusa Dempul BPO 3545B</a></h3>
                <p class="description">Dempul adalah bahan yang digunakan untuk mengisi dan meratakan permukaan yang tidak rata atau berlubang sebelum proses pengecatan ulang atau refinishing.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/2kprimersurfacer.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=5') }}">2K Productive Primer 6116</a></h3>
                <p class="description">Surfacer adalah jenis cat dasar yang digunakan untuk mengisi dan meratakan permukaan dengan mengisi kecacatan kecil dan menghilangkan cacat permukaan seperti goresan atau bercak, memberikan lapisan yang halus dan siap cat untuk hasil pengecatan yang lebih baik dan tahan lama.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/binder.png') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=6') }}">Binder</a></h3>
                <p class="description">Binder atau pengikat dalam konteks cat atau pelapis adalah komponen utama yang berfungsi untuk mengikat partikel-partikel pigmen dan bahan pengisi bersama-sama setelah pengeringan, membentuk lapisan yang padat, tahan terhadap cuaca, dan memberikan daya tahan terhadap abrasi dan korosi.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/thinnerpu.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=7') }}">Medusa Thinner</a></h3>
                <p class="description">Thinner adalah bahan kimia yang digunakan untuk mencairkan atau melarutkan cat, sealer, atau pelapis lainnya agar lebih mudah diaplikasikan dengan spray gun atau alat aplikator lainnya.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/basecoat.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=8') }}">Basecoat</a></h3>
                <p class="description">Basecoat adalah lapisan cat pertama dalam sistem cat dua-lapis (basecoat/clearcoat) yang memberikan warna dan efek estetika pada kendaraan.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/clearcoatms1200.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=9') }}">Clearcoat MS 1200s</a></h3>
                <p class="description">Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/clearcoaths2850.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=10') }}">Clearcoat HS 2850</a></h3>
                <p class="description">Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <img src="{{ asset('import/assets/img/clearcoatsfd3888.jpg') }}" class="img-fluid" alt="...">
              <div class="course-content">
                <h3><a href="{{ url('/detailproduk?param=11') }}">Clearcoat Super Fast Dry 3888</a></h3>
                <p class="description">Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.</p>
                <div class="trainer d-flex justify-content-between align-items-center">
                </div>
              </div>
            </div>
          </div> <!-- End Course Item-->

        </div>

      </div>

    </section><!-- /Courses Section -->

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