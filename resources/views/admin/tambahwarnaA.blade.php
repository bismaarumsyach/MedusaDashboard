@extends('layouts.appA')

@section('title')

@section('content')
<div class="containertable">
    <h2>Tambah Warna</h2>
    
    <form action="{{ route('warnaA.store') }}" method="POST" autocomplete="off">
        @csrf
        <div class="form-group">
            <label for="kode_warna">Kode Warna</label>
            <input type="text" class="form-control" id="kode_warna" name="kode_warna" required>
        </div>
        <div class="form-group">
            <label for="nama_warna">Nama Warna</label>
            <input type="text" class="form-control" id="nama_warna" name="nama_warna" required>
        </div>
        <div class="form-group">
          <label for="kelompokwarna">Kelompok Warna</label>
          <select name="kelompokwarna" id="kelompokwarna" class="form-control" required>
              <option></option> <!-- Opsi kosong untuk placeholder -->
              @foreach ($kelompokwarna as $warnakelompok)
                  <option value="{{ $warnakelompok->kelompokwarna }}">{{ $warnakelompok->kelompokwarna }}</option>
              @endforeach
          </select>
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

        $('#kelompokwarna').select2({
            placeholder: 'Pilih kelompok warna',
            allowClear: true,
            dropdownAutoWidth: true,
            width: '100%'
        });
    });
</script>
@endsection
