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
</style>

@section('content')
<div class="containertable">
    <div class="header-container">
        <div class="header-left">
            <h2>Data Formula</h2>
        </div> 
    

        <div class="header-right">
            <form method="GET" action="{{ route('dataformula.index') }}" class="search01">
                <input class="search-container form-control" type="text" name="search" value="{{ $search }}" placeholder="Cari..." autocomplete="off">
                <button type="submit" class="searchButton01">
                    <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
                </button>
            </form>
        </div>
    </div>

    <div>
        <a method="GET" href="{{ route('formula.create') }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Formula
        </a>
    </div>

    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pembuat</th>
                    <th>Kode Warna</th>
                    <th>Warna</th>
                    <th>Mobil</th>
                    <th>Var</</th>
                    <th>Updated</th>
                    <th>Pratinjau</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($formulas as $index => $formula)
                <tr>
                    <td>{{ $formulas->firstItem() + $index }}</td>
                    <td>{{ optional($formula->user)->username }}</td>
                    <td>{{ $formula->warna->kode_warna }}</td>
                    <td>{{ $formula->warna->nama_warna }}</td>
                    <td>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</td>
                    <td>{{ $formula->varian }}</td>
                    <td>{{ $formula->updated_at }}</td>
                    <td style="display: flex; align-items: center; justify-content: center;">
                        <div style="width: 50px; height: 30px; background-color: {{ $formula->RGBA }}; border: 1px solid #000;"></div>
                    </td>
                    <td>
                        <a href="{{ route('lihatdata', ['id' => $formula->id]) }}" class="btn btn-primary btn-small">Lihat</a>
                        <button class="btn btn-danger btn-small" onclick="confirmDelete({{ $formula->id }})">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">
    {{ $formulas->links('vendor.custom') }}
</div>

<script>
function searchTable() {
    var input = document.getElementById("searchInput").value.toUpperCase();
    var table = document.querySelector(".styled-table");
    var rows = table.getElementsByTagName("tr");
    for (var i = 1; i < rows.length; i++) {
        var cells = rows[i].getElementsByTagName("td");
        var found = false;
        for (var j = 0; j < cells.length; j++) {
            var cell = cells[j];
            if (cell) {
                var textValue = cell.textContent || cell.innerText;
                if (textValue.toUpperCase().indexOf(input) > -1) {
                    found = true;
                    break;
                }
            }
        }
        rows[i].style.display = found ? "" : "none";
    }
}

function confirmDelete(id) {
    if (confirm("Apakah anda yakin untuk menghapus ini?")) {
        window.location.href = "/hapusdata/" + id;
    }
}
</script>
@endsection
