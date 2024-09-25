@extends('layouts.appSA')

@section('title')

@section('content')
<div class="containertable">
    <h1>Tambah Mobil</h1>

    <div style="width: 100px; height: 100px; background-color: {{ $formula->RGBA }};"></div>
    <p>Kode Pratinjau Awal : {{ $formula->RGBA }}</p>

    <input type="file" id="imageInput" onchange="previewImage(event)">
    <img id="imagePreview" style="max-width: 100%; display: none; margin-top: 10px;" onclick="pickColor(event)">

    <div id="newColorPreview" style="margin-top: 20px; width: 100px; height: 100px; background-color: transparent;"></div>
    <p>Kode Pratinjau Baru : <span id="newRgbaCode">Belum dipilih</span></p>

    <form action="{{ route('formula.update-rgba', $formula->id) }}" method="POST">
        @csrf
        <input type="hidden" name="new_rgba" id="newRgbaInput">
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    </form>
    

</div>
@endsection

@section('scripts')
<script>
    function previewImage(event) {
        var image = document.getElementById('imagePreview');
        var reader = new FileReader();
        
        reader.onload = function(){
            image.src = reader.result;
            image.style.display = 'block'; // Menampilkan gambar setelah diunggah
    }
    
    reader.readAsDataURL(event.target.files[0]);
}

function pickColor(event) {
    var img = document.getElementById('imagePreview');
    var canvas = document.createElement('canvas');
    var ctx = canvas.getContext('2d');
    canvas.width = img.width;
    canvas.height = img.height;
    
    ctx.drawImage(img, 0, 0, img.width, img.height);
    
    var x = event.offsetX;
    var y = event.offsetY;
    var pixel = ctx.getImageData(x, y, 1, 1).data; // Mendapatkan data pixel
    
    var rgba = `rgba(${pixel[0]}, ${pixel[1]}, ${pixel[2]}, ${pixel[3] / 255})`;
    
    // Tampilkan pratinjau warna baru
    document.getElementById('newColorPreview').style.backgroundColor = rgba;
    document.getElementById('newRgbaCode').textContent = rgba;

    // Simpan nilai RGBA ke input hidden untuk dikirim
    document.getElementById('newRgbaInput').value = rgba;
}
</script>
@endsection
