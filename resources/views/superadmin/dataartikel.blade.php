@extends('layouts.appSA')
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
    @media (max-width: 768px) {
    .input-group {
        flex-direction: row !important; 
        gap: 10px;
        padding: 8px;
    }
    .input-group input,
    .input-group button {
        width: auto !important;
    }

    }
</style>


@section('content')
<div class="containertable">
    <div class="header-container">
        <div class="header-left">
            <h2>Data Artikel</h2>

        </div>
        
        <div class="header-right">
            <form method="GET" action="{{ route('artikel.index') }}" class="search01">
                <input class="search-container form-control" type="text" name="search" value="{{ $search }}" placeholder="Cari..." autocomplete="off">
                <button type="submit" class="searchButton01">
                    <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
                </button>
            </form>
        </div>
    </div>
    <div>
        <a href="{{ route('artikel.create') }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Artikel
        </a>        
    </div>
    
    
    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($infoproduk as $index => $item)
                <tr>
                    <td style="text-align: center;">
                        {{ ($infoproduk->currentPage() - 1) * $infoproduk->perPage() + $index + 1 }}
                    </td>
                    <td>{{ $item->judul }}</td> <!-- Ganti $infoproduk dengan $item -->
                    <td style="text-align: center;">
                        <a href="{{ route('artikel.detail', $item->id) }}" class="btn btn-info btn-small">Edit</a>
                        <form action="{{ route('artikel.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="pagination">
            {{ $infoproduk->appends(['search' => $search])->links('vendor.custom') }}
        </div>
        @if(session('success'))
            <script>
                alert('{{ session('success') }}');
            </script>
        @endif

        @if(session('error'))
            <script>
                alert('{{ session('error') }}');
            </script>
        @endif
    </div>
</div>
@endsection