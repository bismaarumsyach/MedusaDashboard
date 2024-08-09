@extends('layouts.appA')

@section('title')

@section('content')
<div class="containertable">
    <h2>Tambah Formula</h2>
 
    <form method="POST" action="{{ route('formulaA.store') }}">
        @csrf
        
        <!-- Field untuk warna -->
        <div class="form-group">
            <label for="idwarna">Warna:</label>
            <select name="idwarna" id="idwarna" class="form-control">
                <option></option> <!-- Opsi kosong untuk placeholder -->
                @foreach ($warnas as $warna)
                    <option value="{{ $warna->id }}">{{ $warna->nama_warna }} ({{ $warna->kode_warna }})</option>
                @endforeach
            </select>
        </div>

        <!-- Field untuk mobil -->
        <div class="form-group">
            <label for="idmobil">Mobil:</label>
            <select name="idmobil" id="idmobil" class="form-control">
                <option></option> <!-- Opsi kosong untuk placeholder -->
                @foreach ($mobils as $mobil)
                    <option value="{{ $mobil->id }}">{{ $mobil->merek }} {{ $mobil->model }} {{ $mobil->tahun }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tahunformula">Tahun Formula:</label>
            <input type="text" name="tahunformula" id="tahunformula" class="form-control" placeholder="Masukkan tahun formula dibuat" required>
            <small id="tahunError" class="text-danger" style="display: none;">Tolong masukkan tahun pembuatan formula dengan benar.</small>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <div style="margin-top: 10px">
        <h6>Warna atau mobil belum ada pada opsi pilihan?</h6>
    </div>
    <div style="margin-top: 10px;">
        <a href="{{ route('warnaA.create', ['redirect' => 'tambahformula']) }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Warna
        </a>
    </div>
    <div style="margin-top: 10px;">
        <a href="{{ route('mobilA.create', ['redirect' => 'tambahformula']) }}" class="btn btn-success mb-0 btn-small">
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
@endsection
