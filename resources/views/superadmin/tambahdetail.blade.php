@extends('layouts.appSA')

@section('title', 'Tambah Warna')

@section('content')
<div class="containertable">
    <h2>Tambah Warna</h2>
    
    <form action="{{ route('warna.store') }}" method="POST" autocomplete="off">
        @csrf
        <div class="form-group">
            <label for="kode_warna">Kode Warna</label>
            <input type="text" class="form-control" id="kode_warna" name="kode_warna" required>
        </div>
        <div class="form-group">
            <label for="nama_warna">Nama Warna</label>
            <input type="text" class="form-control" id="nama_warna" name="nama_warna" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#kode_warna').select2();
    });
</script>
@endsection
