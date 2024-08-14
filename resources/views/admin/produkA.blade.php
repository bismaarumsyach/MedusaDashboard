@extends('layouts.appA')

@section('title')
<style>
    .download-link {
    color: #000000; /* Black color */
    text-decoration: none; /* Removes the underline */
    font-weight: bold; /* Makes the link text bold */
    transition: color 0.3s ease; /* Smooth transition for hover effect */
    }

    .download-link:hover {
    color: #333333; /* Dark gray on hover for a subtle effect */
    text-decoration: underline; /* Adds underline on hover */
    }


</style>
@section('content')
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
                    <img src="{{ asset('import/assets/img/mddgr.jpg') }}" class="img-fluid" alt="Medusa Degreaser">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 1]) }}">Medusa Degreaser</a></h3>
                        <p class="description">Degreaser adalah material yang digunakan untuk menghilangkan lemak, minyak, dan kotoran yang menempel pada permukaan.</p>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/1kplasticprimer.png') }}" class="img-fluid" alt="1K Plastic Primer">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 2]) }}">1K Plastic Primer</a></h3>
                        <p class="description">Plastic primer adalah jenis cat dasar atau lapisan dasar yang dirancang khusus untuk digunakan pada permukaan plastik.</p>
                        <!-- Menggunakan iframe -->
                        <a href="{{ url('pdfs/TDS 6666 PP PRIMER Medusa.pdf') }}" target="_blank" class="download-link">Lihat TDS</a>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/epoxye58.jpg') }}" class="img-fluid" alt="Epoxy Primer Filler Grey E58">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 3]) }}">Epoxy Primer Filler Grey E58</a></h3>
                        <p class="description">Epoxy primer adalah lapisan dasar yang menggunakan bahan dasar epoxy untuk memberikan adhesi kuat, perlindungan terhadap korosi, dan kekuatan mekanis pada berbagai substrat sebelum pengaplikasian lapisan cat.</p>
                        <a href="{{ url('pdfs/TDS E58  00096 Epoxy Primer Filler Medusa.pdf') }}" target="_blank" class="download-link">Lihat TDS</a>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/dempul3545b.jpg') }}" class="img-fluid" alt="Medusa Dempul BPO 3545B">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 4]) }}">Medusa Dempul BPO 3545B</a></h3>
                        <p class="description">Dempul adalah bahan yang digunakan untuk mengisi dan meratakan permukaan yang tidak rata atau berlubang sebelum proses pengecatan ulang atau refinishing.</p>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/2kprimersurfacer.jpg') }}" class="img-fluid" alt="2K Productive Primer 6116">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 5]) }}">2K Productive Primer 6116</a></h3>
                        <p class="description">Surfacer adalah jenis cat dasar yang digunakan untuk mengisi dan meratakan permukaan dengan mengisi kecacatan kecil dan menghilangkan cacat permukaan seperti goresan atau bercak, memberikan lapisan yang halus dan siap cat untuk hasil pengecatan yang lebih baik dan tahan lama.</p>
                        <a href="{{ url('pdfs/TDS 6116 - 2K productive Primer Medusa.pdf') }}" target="_blank" class="download-link">Lihat TDS</a>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/binder.png') }}" class="img-fluid" alt="Binder">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 6]) }}">Binder</a></h3>
                        <p class="description">Binder atau pengikat dalam konteks cat atau pelapis adalah komponen utama yang berfungsi untuk mengikat partikel-partikel pigmen dan bahan pengisi bersama-sama setelah pengeringan, membentuk lapisan yang padat, tahan terhadap cuaca, dan memberikan daya tahan terhadap abrasi dan korosi.</p>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/thinnerpu.jpg') }}" class="img-fluid" alt="Medusa Thinner">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 7]) }}">Medusa Thinner</a></h3>
                        <p class="description">Thinner adalah bahan kimia yang digunakan untuk mencairkan atau melarutkan cat, sealer, atau pelapis lainnya agar lebih mudah diaplikasikan dengan spray gun atau alat aplikator lainnya.</p>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/basecoat.jpg') }}" class="img-fluid" alt="Basecoat">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 8]) }}">Basecoat</a></h3>
                        <p class="description">Basecoat adalah lapisan cat pertama dalam sistem cat dua-lapis (basecoat/clearcoat) yang memberikan warna dan efek estetika pada kendaraan.</p>
                        <a href="{{ url('pdfs/MD 1K - BASECOAT.pdf') }}" target="_blank" class="download-link">Lihat TDS</a>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/clearcoatms1200.jpg') }}" class="img-fluid" alt="Clearcoat MS 1200s">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 9]) }}">Clearcoat MS 1200s</a></h3>
                        <p class="description">Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.</p>
                        <a href="{{ url('pdfs/1200S - Clearcoat 2-1.pdf') }}" target="_blank" class="download-link">Lihat TDS</a>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/clearcoaths2850.jpg') }}" class="img-fluid" alt="Clearcoat HS 2850">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 10]) }}">Clearcoat HS 2850</a></h3>
                        <p class="description">Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.</p>
                        <a href="{{ url('pdfs/2850 S - Super High Gloss Clear.pdf') }}" target="_blank" class="download-link">Lihat TDS</a>
                    </div>
                </div>
            </div><!-- End Course Item-->

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                    <img src="{{ asset('import/assets/img/clearcoatsfd3888.jpg') }}" class="img-fluid" alt="Clearcoat Super Fast Dry 3888">
                    <div class="course-content">
                        <h3><a href="{{ url('/produkA', ['param' => 11]) }}">Clearcoat Super Fast Dry 3888</a></h3>
                        <p class="description">Clearcoat bertujuan untuk memberikan kilap yang tinggi, melindungi warna dasar dari faktor lingkungan seperti sinar UV, dan meningkatkan ketahanan terhadap goresan dan kerusakan mekanis lainnya.</p>
                    </div>
                </div>
            </div><!-- End Course Item-->

        </div>
    </div>

</main>
@endsection
