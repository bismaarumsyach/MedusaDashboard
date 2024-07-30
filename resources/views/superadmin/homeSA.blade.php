@extends('layouts.appSA')

@section('title', 'Home - Mentor Bootstrap Template')

@section('content')
  <section id="hero" class="hero section">
    <picture>
      <source media="(max-width: 768px)" srcset="{{ asset('import/assets/img/logocnv.png') }}">
      <img src="{{ asset('import/assets/img/cnvlogo.jpg') }}" alt="Logo" data-aos="fade-in">
    </picture>

    <div class="container">
      <h2 data-aos="fade-up" data-aos-delay="100">Medusa<br>Automotive Paint</h2>
      <p data-aos="fade-up" data-aos-delay="200">Pilihan sempurna untuk kendaraan anda</p>
      <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
        <a href="{{ url('/formula') }}" class="btn-get-started">Search Formulas</a>
      </div>
    </div>
  </section>
@endsection
