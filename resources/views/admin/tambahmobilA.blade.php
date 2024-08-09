@extends('layouts.appA')

@section('title')

@section('content')
<div class="containertable">
    <h1>Tambah Mobil</h1>
    
    <form action="{{ route('mobilA.store') }}" method="POST" autocomplete="off">
        @csrf

        <div class="form-group">
            <label for="nama_merek_baru">Merek</label>
            <input type="text" id="nama_merek_baru" name="nama_merek_baru" class="form-control"
                   placeholder="Masukkan nama merek dengan huruf kapital" required pattern="[A-Z\s]+" title="Harus berupa huruf kapital">
        </div>

        <div class="form-group">
            <label for="nama_model_baru">Model</label>
            <input type="text" id="nama_model_baru" name="nama_model_baru" class="form-control" placeholder="Masukkan nama model" required
            pattern="[A-Z][a-zA-Z0-9\s.,-_]*" title="Huruf pertama harus kapital">
        </div>
        <input type="hidden" name="redirect" value="{{ $redirectTo }}">
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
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
    });
</script>
@endsection
