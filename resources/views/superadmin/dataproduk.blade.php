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
            <h2>Data Produk</h2>
        </div>
        <div class="header-right">
            <form method="GET" action="{{ route('produks.index') }}" class="search01">
                <input class="search-container form-control" type="text" name="search" value="{{ $search }}" placeholder="Cari..." autocomplete="off">
                <button type="submit" class="searchButton01">
                    <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
                </button>
            </form>
        </div>
    </div>
    <div>
        <a href="{{ route('produks.create') }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Data Produk
        </a>
    </div>
    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Produk</th>
                    <th>Jenis Produk</th>
                    <th>Massa Jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($produks as $index => $produk)
            <tr>
                <td>{{ ($produks->currentPage() - 1) * $produks->perPage() + $index + 1 }}</td>
                <td>{{ $produk->kode_produk }}</td>
                <td>{{ $produk->jenisProduk->jenis_produk }}</td>
                <td>{{ $produk->massa_jenis }}</td>
                <td>
                    <button class="btn btn-danger btn-small" data-kode_produk="{{ $produk->kode_produk }}" data-page="{{ $produks->currentPage() }}">Hapus</button>    
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $produks->appends(['search' => $search])->links('vendor.custom') }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-danger').on('click', function() {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                var produkId = $(this).data('kode_produk'); // Pastikan ini benar-benar merujuk pada kode_produk
                var currentPage = $(this).data('page'); // Ini opsional, tergantung apakah Anda memerlukan halaman saat menghapus
                
                $.ajax({
                    url: '{{ url('/dataproduk') }}/' + produkId + (currentPage ? '?page=' + currentPage : ''),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert('Data produk berhasil dihapus');
                        location.reload(); 
                    },
                    error: function(response) {
                        alert('Masih ada formula untuk yang menggunakan produk ini, silahkan hapus dahulu di menu "Data Formula"');
                    }
                });
            }
        });
    });
    </script>    
@endsection