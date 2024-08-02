@extends('layouts.appSA')

@section('title')

@section('content')
<div class="containertable">
    <h1>Tambah Produk</h1>
    
    <form action="{{ route('produks.store') }}" method="POST" autocomplete="off">
        @csrf

        <div class="form-group">
            <label for="jenis_produk">Jenis Produk</label>
            <select id="jenis_produk" name="jenis_produk" class="form-control" required>
                <option value="" disabled selected>Pilih Jenis Produk</option>
                @foreach($jenisProduks as $jenisProduk)
                    <option value="{{ $jenisProduk->id }}">{{ $jenisProduk->jenis_produk }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kode_produk">Kode Produk</label>
            <input type="text" id="kode_produk" name="kode_produk" class="form-control" placeholder="Masukkan kode produk" required>
        </div>

        <div class="form-group">
            <label for="massa_jenis">Massa Jenis</label>
            <input type="text" id="massa_jenis" name="massa_jenis" class="form-control" placeholder="Masukkan massa jenis" required pattern="^\d{1,1}(\.\d{0,3})?$" title="masukkan angka dengan format 0.000">
        </div>
        <script>
            document.getElementById('massa_jenis').addEventListener('input', function (e) {
                let value = e.target.value;
                
                // Mengganti koma dengan titik
                value = value.replace(',', '.');
                
                // Memastikan hanya satu titik yang diperbolehkan
                value = value.replace(/(\..*)\./g, '$1');
                
                e.target.value = value;
            });
        </script>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
