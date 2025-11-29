@extends('layouts.appSA')

@section('content')
<div class="containertable">
    <div class="header-container">
        <div class="header-left">
            <h2>Edit Artikel</h2>
        </div>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('artikel.update', $infoproduk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Menggunakan metode PUT untuk pembaruan -->
        <div class="form-group">
            <label for="image">Gambar</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*"> <!-- Input untuk gambar -->
            @if($infoproduk->image)
                <p>Gambar saat ini: <a href="{{ asset($infoproduk->image) }}" target="_blank">Lihat Gambar</a></p>
            @endif
        </div>

        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ $infoproduk->judul }}" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control">{{ $infoproduk->deskripsi }}</textarea>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" class="form-control">{{ $infoproduk->keterangan }}</textarea>
        </div>

        <div class="form-group">
            <label for="tds">TDS (PDF)</label>
            <input type="file" name="tds" id="tds" class="form-control" accept=".pdf"> <!-- Input untuk PDF -->
            @if($infoproduk->tds)
                <p>TDS saat ini: <a href="{{ asset($infoproduk->tds) }}" target="_blank">Lihat TDS</a></p>
            @endif
        </div>
        
        <h3>Detail Produk</h3>
        <div id="detailProdukContainer">
            @foreach($detailinfoproduk as $detail)
                <div class="detail-product">
                    <div class="form-group">
                        <label for="subjudul_{{ $detail->id }}">Subjudul</label>
                        <input type="text" name="subjudul[{{ $detail->id }}]" id="subjudul_{{ $detail->id }}" class="form-control" value="{{ $detail->subjudul }}" required>
                    </div>
                    <div class="form-group">
                        <label for="isi_{{ $detail->id }}">Isi</label>
                        <textarea name="isi[{{ $detail->id }}]" id="isi_{{ $detail->id }}" class="form-control" required>{{ $detail->isi }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" id="addDetail" class="btn btn-secondary">Tambah Subjudul</button>
        
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
<script>
    let detailIndex = {{ count($detailinfoproduk) }}; // Mulai dari jumlah detail yang sudah ada
    document.getElementById('addDetail').addEventListener('click', function() {
        var container = document.getElementById('detailProdukContainer');
        var newDetail = document.createElement('div');
        newDetail.classList.add('detail-product');
        newDetail.innerHTML = `
            <div class="form-group">
                <label for="subjudul_${detailIndex}">Subjudul</label>
                <input type="text" name="subjudul[]" id="subjudul_${detailIndex}" class="form-control" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="isi_${detailIndex}">Isi</label>
                <textarea name="isi[]" id="isi_${detailIndex}" class="form-control" required autocomplete="off"></textarea>
            </div>
        `;
        container.appendChild(newDetail);
        detailIndex++; // Increment index for the next detail
    });
</script>
@endsection