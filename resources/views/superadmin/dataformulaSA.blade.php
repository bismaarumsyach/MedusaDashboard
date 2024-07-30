@extends('layouts.appSA')
<style>
  .header-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px; /* Menambahkan margin bawah agar terlihat lebih baik */
  }
  .header-container h2 {
      margin: 0; /* Menghapus margin bawaan pada h2 */
  }
  .search-container {
      width: 200px;
      padding: 5px;
      font-size: 14px;
  }
  </style>


@section('content')
<div class="containertable">
    <div class="header-container">
        <h2>Data Formula</h2>
        <input class="search-container" type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari..." autocomplete="off">
    </div>
    <div>
        <a method="GET" href="{{ route('formula.create') }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Formula
        </a>
    </div>
    <table class="styled-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pembuat</th>
                <th>Kode Warna</th>
                <th>Warna</th>
                <th>Mobil</th>
                <th>Var</th>
                <th>Updated</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formulas as $index => $formula)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $formula->user->name }}</td>
                <td>{{ $formula->warna->kode_warna }}</td>
                <td>{{ $formula->warna->nama_warna }}</td>
                <td>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</td>
                <td>{{ $formula->varian }}</td>
                <td>{{ $formula->updated_at }}</td>
                <td>
                    <a href="{{ route('lihatdata', ['id' => $formula->id]) }}" class="btn btn-primary btn-small">Lihat</a>
                    <button class="btn btn-danger btn-small" onclick="confirmDelete({{ $formula->id }})">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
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
