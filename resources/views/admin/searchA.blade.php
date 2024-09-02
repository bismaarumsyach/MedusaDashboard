@extends('layouts.appA')

@section('title')

@section('content')
<style>
.shift-right {
  position: relative; /* Atau bisa menggunakan position: absolute; tergantung kebutuhan */
  left: 10px; /* Menggeser elemen ke kanan sebanyak 20px */
}
</style>

<main class="main">
  <!-- About Section -->
  <section id="about" class="about section">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-12">
          <h2>Search Formulas</h2>

          <!-- Form pencarian menggunakan input teks -->
          <form action="{{ route('formulaA.search.results') }}" method="GET" class="search01" autocomplete="off">
            <input type="text" name="query" id="searchTerm" class="searchTerm01" placeholder="Masukkan yang anda cari" value="{{ request('query') }}">
            <button type="submit" class="searchButton01">
                <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
            </button>
          </form>

          <!-- Form pencarian menggunakan dropdown -->
          <form action="{{ route('formulaA.search.results') }}" method="GET" class="search02 mt-3" autocomplete="off">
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
                <option value="">Pilih Tahun Formula</option>
                @foreach($tahunformulas as $tahun)
                    <option value="{{ $tahun->tahunformula }}" {{ (request('tahun') == $tahun->tahunformula) ? 'selected' : '' }}>{{ $tahun->tahunformula }}</option>
                @endforeach
            </select>

            <button type="submit" class="searchButton02">Cari</button>
          </form>

          <!-- Tombol untuk memunculkan form pencarian -->
        <button class="searchButton03" onclick="showSearchForm()">Cari formula melalui gambar</button>

<div id="searchForm" style="display: none;">
    <!-- Input untuk memilih gambar dari file atau mengambil dari kamera -->
    <input type="file" id="imageInput" accept="image/*" capture="environment" onchange="loadImage(event)">

    <!-- Elemen video untuk menangkap gambar -->
    <video id="video" style="display:none; position: relative;" autoplay></video>
    <button id="start-camera" style="margin-top: 10px;" onclick="openCamera()">Buka Kamera</button>
    <button id="capture" style="margin-top: 10px; display:none; background-color: #4CAF50; color: white; border: none; padding: 15px 32px; text-align: center; text-decoration: none; font-size: 16px; border-radius: 8px; cursor: pointer;" onclick="captureImage()">
        <i class="fa fa-camera"></i> Ambil Gambar
    </button>


    <img id="imagePreview" style="max-width: 100%; display: none;" onclick="pickColor(event)">
    <div id="colorPreview" style="width: 80px; height: 80px; margin-top: 10px;"></div>
    <button onclick="searchFormula()" style="margin-top: 10px; margin-bottom: 10px;">Cari Formula dengan Gambar</button>

    <div class="row gy-3 shift-right mt-3" id="search-results"></div>
</div>

          <!-- Tampilkan hasil pencarian jika ada -->
          @if(request()->has('query') && !empty(request()->input('query')) || request()->has('merek') || request()->has('model') || request()->has('kelompokwarna') || request()->has('tahun'))
            <h2>Search Results for Formulas</h2>
            <br></br>
            @if ($formulas->isEmpty())
                <p>No formulas found.</p>
            @else
                <div class="row gy-3 shift-right" id="search-results">
                    @foreach($formulas as $formula)
                    <a class="search-item" href="{{ route('formula.open', ['id' => $formula->id, 'query' => request()->input('query')]) }}">
                        <div class="info">
                            <p>{{ $formula->warna->kode_warna }} / {{ $formula->warna->nama_warna }} / {{ $formula->varian }} / {{ $formula->tahunformula }}</p>
                            <p>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</p>
                        </div>
                        <div class="color-block" style="background-color: {{ $formula->RGBA }};"></div>
                    </a>
                    @endforeach
                </div>
            @endif
          @endif
        </div>
      </div>
    </div>
  </section>
</main>

@endsection

@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
  $(document).ready(function() {
      // Function to populate the model dropdown
      function populateModels(merek, selectedModel = '') {
          if (merek) {
              $.ajax({
                  url: '{{ route('getA.models') }}',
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
<script>
    let selectedColor;

    function loadImage(event) {
        const image = document.getElementById('imagePreview');
        const file = event.target.files[0];
        if (file) {
            image.src = URL.createObjectURL(file);
            image.style.display = 'block';
            document.getElementById('video').style.display = 'none'; // Sembunyikan video
            document.getElementById('start-camera').style.display = 'block'; // Tampilkan tombol
            document.getElementById('capture').style.display = 'none'; // Sembunyikan tombol ambil gambar
        } else {
            document.getElementById('start-camera').style.display = 'block'; // Tampilkan tombol kamera jika tidak ada gambar
        }
    }

    function openCamera() {
        const video = document.getElementById('video');
        navigator.mediaDevices.getUserMedia({ video: true })
            .then((stream) => {
                video.srcObject = stream;
                video.style.display = 'block'; // Tampilkan video
                document.getElementById('start-camera').style.display = 'none'; // Sembunyikan tombol aç
                document.getElementById('capture').style.display = 'block'; // Tampilkan tombol ambil gambar
            })
            .catch((error) => {
                console.error('Kamera tidak dapat diakses:', error);
            });
    }

    function captureImage() {
        const video = document.getElementById('video');
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');

        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        document.getElementById('imagePreview').src = canvas.toDataURL('image/png');
        document.getElementById('imagePreview').style.display = 'block';

        // Menyembunyikan elemen video dan tombol capture
        video.style.display = 'none'; // Sembunyikan video setelah menangkap gambar
        document.getElementById('capture').style.display = 'none'; // Sembunyikan tombol capture
        document.getElementById('start-camera').style.display = 'block'; // Tampilkan kembali tombol
    }

    function pickColor(event) {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const image = document.getElementById('imagePreview');
        
        canvas.width = image.width;
        canvas.height = image.height;
        ctx.drawImage(image, 0, 0, image.width, image.height);

        const rect = image.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const pixelData = ctx.getImageData(x, y, 1, 1).data;

        selectedColor = `rgba(${pixelData[0]}, ${pixelData[1]}, ${pixelData[2]}, ${pixelData[3] / 255})`;
        document.getElementById('colorPreview').style.backgroundColor = selectedColor;
    }

    function searchFormula() {
        if (!selectedColor) {
            return alert('Pilih sebuah warna dari gambar terlebih dahulu.');
        }
        fetch('{{ route('formulaA.search.byColor') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ rgba: selectedColor })
        })
        .then(response => response.json())
        .then(data => displayResults(data))
        .catch(error => console.error('Error:', error));
    }

    function displayResults(formulas) {
        const resultsContainer = document.getElementById('search-results');
        resultsContainer.innerHTML = ''; // Clear previous results

        formulas.forEach(formula => {
            const formulaElement = document.createElement('a');
            formulaElement.className = 'search-item';
            formulaElement.href = `/formulaA/${formula.id}`;

            formulaElement.innerHTML = `
                <div class="info">
                    <p>${formula.warna.kode_warna} / ${formula.warna.nama_warna} / ${formula.varian} / ${formula.tahunformula}</p>
                    <p>${formula.mobil.merek} ${formula.mobil.model ? formula.mobil.model : ''}</p>
                </div>
                <div class="color-block" style="background-color: ${formula.RGBA};"></div>
            `;

            resultsContainer.appendChild(formulaElement);
        });
    }
</script>
<script>
    function showSearchForm() {
        document.getElementById('searchForm').style.display = 'block';
    }
</script>
@endsection
