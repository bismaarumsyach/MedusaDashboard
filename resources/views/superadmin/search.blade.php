@extends('layouts.appSA')

@section('title')

@section('content')
<style>
.shift-right {
  position: relative; /* Atau bisa menggunakan position: absolute; tergantung kebutuhan */
  left: 10px; /* Menggeser elemen ke kanan sebanyak 20px */
}
#video {
    width: 100%;
    max-width: 100%;
    height: auto;
    display: none; /* Tetap sembunyikan video sampai diperlukan */
    position: relative;
}

</style>
<main class="main">
  <!-- About Section -->
  <section id="about" class="about section">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-12">
          <h2>Search Formulas</h2>

          <button class="searchButton03 mb-3" onclick="toggleSearchForm('ketikan')">Cari formula melalui ketikan</button>

          <!-- Form pencarian menggunakan input teks -->
          <form action="{{ route('formula.search.results') }}" method="GET" class="search01" autocomplete="off" style="display: none;">
            <input type="text" name="query" id="searchTerm" class="searchTerm01" placeholder="Masukkan yang anda cari" value="{{ request('query') }}">
            <button type="submit" class="searchButton01">
                <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
            </button>
          </form>

          <button class="searchButton03 mb-3" onclick="toggleSearchForm('dropdown')">Cari formula melalui dropdown</button>

          <!-- Form pencarian menggunakan dropdown -->
          <form action="{{ route('formula.search.results') }}" method="GET" class="search02 mt-3" autocomplete="off" style="display: none;">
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
          <button class="searchButton03 mb-3" onclick="toggleSearchForm('image')">Cari formula melalui gambar</button>

<div id="searchFormImage" style="display: none;">
    <!-- Input untuk memilih gambar dari file atau mengambil dari kamera -->
    <input type="file" id="imageInput" accept="image/*" style="display: none;">
    
    <button id="fileButton">Pilih Foto</button>
    <button id="cameraButton">Ambil Foto dengan Kamera</button>

    <video id="videoPreview" style="max-width: 100%; display: none; margin-top: 10px;"></video>
    <img id="imagePreview" style="max-width: 100%; display: none; margin-top: 10px;" onclick="pickColor(event)">
    <button id="captureButton" style="display: none;">Ambil Foto</button>
    <div id="colorPreview" style="width: 80px; height: 80px; margin-top: 10px;"></div>
    <button class="spk" onclick="searchFormula()" style="margin-top: 10px; margin-bottom: 10px;">Cari melalui warna yang dipilih</button>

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
                        {{-- <div class="color-block" style="background-color: {{ $formula->RGBA }};"></div> --}}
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
<script>
    let selectedColor;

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
        fetch('{{ route('formula.search.byColor') }}', {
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
            formulaElement.href = `/formula/${formula.id}`;

            formulaElement.innerHTML = `
                <div class="info">
                    <p>${formula.warna.kode_warna} / ${formula.warna.nama_warna} / ${formula.varian} / ${formula.tahunformula}</p>
                    <p>${formula.mobil.merek} ${formula.mobil.model ? formula.mobil.model : ''}</p>
                </div>
                <div class="color-block" style="background-color: ${formula.RGBA};"></div>  
                 <div class="color-block" style="background-color: ${selectedColor}; margin-left: 3px;"></div>
            `;

            resultsContainer.appendChild(formulaElement);
        });
    }

    // Tambahkan fungsi-fungsi baru berikut:
    const imageInput = document.getElementById('imageInput');
    const fileButton = document.getElementById('fileButton');
    const cameraButton = document.getElementById('cameraButton');
    const captureButton = document.getElementById('captureButton');
    const imagePreview = document.getElementById('imagePreview');

    fileButton.addEventListener('click', function() {
        imageInput.removeAttribute('capture');
        imageInput.click();
    });

    function hasBackCamera() {
        return navigator.mediaDevices && navigator.mediaDevices.getUserMedia;
    }

    cameraButton.addEventListener('click', function() {
        // Reset the image preview and clear the image source
        const imagePreview = document.getElementById('imagePreview');
        imagePreview.style.display = 'none';
        imagePreview.src = '';

        // Reset the color preview
        const colorPreview = document.getElementById('colorPreview');
        colorPreview.style.backgroundColor = '';

        // Check if the device has a back camera
        if (hasBackCamera()) {
            // Access the webcam stream
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    const videoPreview = document.getElementById('videoPreview');
                    videoPreview.srcObject = stream;
                    videoPreview.onloadedmetadata = function(e) {
                        videoPreview.play();
                        videoPreview.style.display = 'block';
                        captureButton.style.display = 'block';

                        // Save the video stream for later use
                        imageInput.dataset.videoStream = stream;
                    };
                })
                .catch(function(err) {
                    console.log('Terjadi kesalahan saat mengakses kamera: ', err);
                });
        } else {
            // If there is no back camera, use the front camera
            imageInput.setAttribute('capture', 'user');
            imageInput.click();
        }
    });



    captureButton.addEventListener('click', function() {
    const videoStream = imageInput.dataset.videoStream;
    const videoPreview = document.getElementById('videoPreview');

    // Ambil gambar dari video preview
    const canvas = document.createElement('canvas');
    canvas.width = videoPreview.videoWidth;
    canvas.height = videoPreview.videoHeight;
    const context = canvas.getContext('2d');
    context.drawImage(videoPreview, 0, 0, canvas.width, canvas.height);
    const imageData = canvas.toDataURL();

    // Tampilkan gambar di elemen #imagePreview
    const imagePreview = document.getElementById('imagePreview');
    imagePreview.src = imageData;
    imagePreview.style.display = 'block';

    // Sembunyikan video preview
    videoPreview.style.display = 'none';
    captureButton.style.display = 'none';

    // Di sini Anda bisa melakukan apa saja dengan imageData, seperti mengirimkannya ke server
    console.log('Image data:', imageData);
    console.log('Video stream:', videoStream);
    });

    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

</script>
<script>
    function toggleSearchForm(type) {
    var searchForm01 = document.querySelector('.search01');
    var searchForm02 = document.querySelector('.search02');
    var searchFormImage = document.getElementById('searchFormImage');

    if (type === 'ketikan') {
        searchForm01.style.display = (searchForm01.style.display === 'none') ? 'flex' : 'none';
        searchForm02.style.display = 'none';
        searchFormImage.style.display = 'none';
    } else if (type === 'dropdown') {
        searchForm01.style.display = 'none';
        searchForm02.style.display = (searchForm02.style.display === 'none') ? 'flex' : 'none';
        searchFormImage.style.display = 'none';
    } else if (type === 'image') {
        searchForm01.style.display = 'none';
        searchForm02.style.display = 'none';
        searchFormImage.style.display = (searchFormImage.style.display === 'none') ? 'block' : 'none';
    }
    }
</script>
    
<script>
    function isLaptop() {
        // Gunakan user agent untuk mendeteksi perangkat
        const userAgent = navigator.userAgent.toLowerCase();
        
        // Periksa jika perangkat adalah mobile atau tablet
        const isMobile = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/.test(userAgent);

        return !isMobile; // Kembalikan true jika bukan perangkat mobile
    }

    if (!isLaptop()) {
        // Sembunyikan tombol jika bukan laptop
        document.getElementById("cameraButton").style.display = "none";
    }
</script>
@endsection
