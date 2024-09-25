
@extends('layouts.appA')

@section('title')
<style>
  .shift-right {
  position: relative; /* Atau bisa menggunakan position: absolute; tergantung kebutuhan */
  left: 10px; /* Menggeser elemen ke kanan sebanyak 20px */
}

</style>
@section('content')
  <section id="hero" class="hero section">
    <picture>
      <source media="(max-width: 768px)" srcset="{{ asset('import/assets/img/logocnv.png') }}">
      <img src="{{ asset('import/assets/img/cnvlogo.jpg') }}" alt="Logo" data-aos="fade-in">
    </picture>

    <div class="container">
      <h2 data-aos="fade-up" data-aos-delay="100" style="color: #000000;">
        Medusa<br>Automotive Paint
      </h2>
      <p data-aos="fade-up" data-aos-delay="200" style="color: #000000;">
        Cat terbaik untuk kendaraan anda
      </p>
      <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300" >
        <a href="{{ url('/formulaA') }}" class="btn-get-started" style="color: #000000;">
          Search Formulas
        </a>
      </div>
    </div>
      
  </section>

  @php
    $recentFormulas = \App\Models\RecentFormula::where('user_id', auth()->id())
                        ->with('formula.warna', 'formula.mobil')
                        ->orderBy('created_at', 'desc')
                        ->take(3)
                        ->get();
  @endphp

  <main class="main">
    <section id="about" class="about section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-12">
            <div class="row gy-3 shift-right" id="search-results">
              @if($recentFormulas->isNotEmpty())
              <h4>Recent Formulas</h4>
              @foreach($recentFormulas as $recent)
                  <a class="search-item" href="{{ route('formulaA.open', ['id' => $recent->formula->id]) }}">
                    <div class="info">
                      <p>{{ $recent->formula->warna->kode_warna }} / {{ $recent->formula->warna->nama_warna }} / {{ $recent->formula->varian }} / {{ $recent->formula->tahunformula }}</p>
                      <p>{{ $recent->formula->mobil->merek }} {{ $recent->formula->mobil->model }}</p>
                    </div>
                    <div class="color-block" style="background-color: {{ $recent->formula->RGBA }};"></div>
                  </a>
              @endforeach
              @endif

          </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  
@endsection