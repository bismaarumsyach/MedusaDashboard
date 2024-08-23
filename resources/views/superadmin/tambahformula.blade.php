@extends('layouts.appSA')
<style>
    /* Gaya untuk gambar */
    #preview {
        display: block;
        max-width: 100%; /* Responsif */
        height: auto; 
        cursor: crosshair; /* Kursor sniper */
    }

    #rgbaColor {
        width: 100px; 
        height: 100px; 
        border: 1px solid #000;
    }

    /* Jika Anda menggunakan canvas untuk preview, tambahkan gaya di sini */
    canvas {
        cursor: crosshair; /* Mengubah kursor menjadi crosshair saat melayang di atas canvas */
    }
</style>
@section('title')

@section('content')
<div class="containertable">
    <h2>Tambah Formula</h2>
 
    <form method="POST" action="{{ route('formula.store') }}" enctype="multipart/form-data">
        @csrf
    
        <!-- Field untuk warna -->
        <div class="form-group">
            <label for="idwarna">Warna:</label>
            <select name="idwarna" id="idwarna" class="form-control">
                <option></option>
                @foreach ($warnas as $warna)
                    <option value="{{ $warna->id }}">{{ $warna->nama_warna }} ({{ $warna->kode_warna }})</option>
                @endforeach
            </select>
        </div>
    
        <!-- Field untuk mobil -->
        <div class="form-group">
            <label for="idmobil">Mobil:</label>
            <select name="idmobil" id="idmobil" class="form-control">
                <option></option>
                @foreach ($mobils as $mobil)
                    <option value="{{ $mobil->id }}">{{ $mobil->merek }} {{ $mobil->model }} {{ $mobil->tahun }}</option>
                @endforeach
            </select>
        </div>
    
        <div class="form-group">
            <label for="tahunformula">Tahun Formula:</label>
            <input type="text" name="tahunformula" id="tahunformula" class="form-control" placeholder="Masukkan tahun formula dibuat" required autocomplete="off">
        </div>
    
        <div class="form-group">
            <label for="image">Upload Foto:</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
        </div>
    
        <div>
            <img id="preview" src="#" alt="Preview" style="display: none; max-width: 100%; height: auto; cursor: crosshair;" />
        </div>
    
        <input type="hidden" name="rgba" id="rgbaValue" />
        <div id="rgbaColor" style="width: 100px; height: 100px; border: 1px solid #000; margin-top: 10px;"></div>
    
        <button type="submit" class="btn btn-primary mt-3">Submit</button>
    </form>

    <div style="margin-top: 10px">
        <h6>Warna atau mobil belum ada pada opsi pilihan?</h6>
    </div>
    <div style="margin-top: 10px;">
        <a href="{{ route('warna.create', ['redirect' => 'tambahformula']) }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Warna
        </a>
    </div>
    <div style="margin-top: 10px;">
        <a href="{{ route('mobil.create', ['redirect' => 'tambahformula']) }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Mobil
        </a>
    </div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#idwarna').select2({
            placeholder: 'Pilih warna',
            allowClear: true,
            dropdownAutoWidth: true,
            width: '100%'
        });

        $('#idmobil').select2({
            placeholder: 'Pilih mobil',
            allowClear: true,
            dropdownAutoWidth: true,
            width: '100%'
        });

        // Validasi tahun formula
        $('form').on('submit', function(event) {
            var tahunformula = $('#tahunformula').val();
            var tahunError = $('#tahunError');

            if (tahunformula && (tahunformula < 1901 || tahunformula > 2155)) {
                event.preventDefault();
                tahunError.show();
            } else {
                tahunError.hide();
            }
        });
    });
</script>
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('preview');
                img.src = e.target.result;
                img.style.display = 'block'; // Tampilkan gambar
            };
            reader.readAsDataURL(file);
        }
    });
    
    document.getElementById('preview').addEventListener('click', function(event) {
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
    
        const img = this; 
        const imgRect = img.getBoundingClientRect();
    
        // Mengatur ukuran canvas sama dengan ukuran gambar asli
        canvas.width = img.naturalWidth;
        canvas.height = img.naturalHeight;
        context.drawImage(img, 0, 0);
    
        // Hitung posisi klik berdasarkan ukuran gambar
        const x = (event.clientX - imgRect.left) / (imgRect.width / img.naturalWidth);
        const y = (event.clientY - imgRect.top) / (imgRect.height / img.naturalHeight);
    
        // Validasi klik
        if (x < 0 || x >= img.naturalWidth || y < 0 || y >= img.naturalHeight) {
            return;
        }
    
        const pixel = context.getImageData(Math.floor(x), Math.floor(y), 1, 1).data;
        const rgba = `rgba(${pixel[0]}, ${pixel[1]}, ${pixel[2]}, ${pixel[3] / 255})`;
        
        // Tampilkan warna preview
        document.getElementById('rgbaColor').style.backgroundColor = rgba; 
        document.getElementById('rgbaValue').value = rgba; 
    });
    </script>
    
@endsection
