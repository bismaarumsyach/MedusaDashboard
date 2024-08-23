@extends('layouts.appSA')

@section('title')
<style>
    .header-container {
        display: flex;
        justify-content: space-between; /* Menyebar elemen di ujung kiri dan kanan */
        align-items: flex-start; /* Menjaga elemen di bagian atas */
        margin-bottom: 5px; /* Menambahkan margin bawah agar terlihat lebih baik */
    }

    .header-left {
        display: flex;
        
    }

    .header-left h2 {
        margin: 0; /* Menghapus margin bawaan pada h2 */
    }

    .header-left .btn {
        margin-top: 10px; /* Jarak antara judul dan tombol "Tambah Warna" */
        
    }

    .header-right {
        display: flex;
        align-items: center; /* Menjaga elemen form (input dan tombol) di tengah secara vertikal */
    }

    .search01 {
        display: flex;
        align-items: center; /* Menjaga elemen form (input dan tombol) di tengah secara vertikal */
    }

    .search-container {
        max-width: 200px; /* Mengatur lebar input maksimal 200px */
        padding: 5px;
        font-size: 14px;
        border-radius: 4px; /* Opsional: untuk sudut input yang lebih halus */
        margin-right: 5px; /* Jarak antara input dan tombol */
    }

    .searchButton01 {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer; /* Menambah cursor pointer pada tombol */
    }

    .searchButton01 .icon {
        width: 20px; /* Sesuaikan ukuran ikon sesuai kebutuhan */
        height: 20px; /* Sesuaikan ukuran ikon sesuai kebutuhan */
    }

    .table-responsive {
        margin-top: 0px;
    }
    .styled-table tbody tr:hover {
        background-color: #f1f1f1;
        cursor: pointer;
    }
    .pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 1rem 0;
    }
</style>

@section('content')
<div class="containertable">
    <div class="header-container">
        <div class="header-left">
            <h2>Data Rasio Auxiliary</h2>

        </div>
        
        <div class="header-right">
            <form method="GET" action="{{ route('aux.index') }}" class="search01">
                <input class="search-container form-control" type="text" name="search" value="{{ $search }}" placeholder="Cari..." autocomplete="off">
                <button type="submit" class="searchButton01">
                    <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
                </button>
            </form>
        </div>
    </div>
    <div>
        <a href="{{ route('auxiliary.create', ['redirect' => 'datarasioauxiliary']) }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Rasio
        </a>
    </div>
    
    
    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk Utama</th>
                    <th>Keterangan</th>
                    <th>Komposisi</th>
                    <th>Rasio</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($rasios as $index => $rasio)
            <tr>
                <td>{{ ($rasios->currentPage() - 1) * $rasios->perPage() + $index + 1 }}</td>
                <td>{{ $rasio->kode_produk_utama }}</td>
                <td>{{ $rasio->keterangan }}</td>
                <td>{{ $rasio->kode_produk_pendukung }}</td>
                <td>{{ $rasio->rasio }}</td>
                <td>
                    <button class="btn btn-danger btn-small" data-id="{{ $rasio->id }}" data-page="{{ $rasios->currentPage() }}">Hapus</button>    
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $rasios->appends(['search' => $search])->links('vendor.custom') }}
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.btn-danger').on('click', function() {
        if (confirm('Apakah Anda yakin ingin menghapus rasio produk ini?')) {
            var rasioId = $(this).data('id');
            var currentPage = $(this).data('page');
            
            $.ajax({
                url: '{{ url('/datarasioauxiliary') }}/' + rasioId + '?page=' + currentPage,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    alert('Rasio berhasil dihapus');
                    location.reload(); // Reload page to reflect changes
                },
                error: function(response) {
                    alert('Masih ada formula dengan warna ini, silahkan hapus dahulu di menu "Data Formula"')
                }
            });
        }
    });
});
</script>
@endsection
