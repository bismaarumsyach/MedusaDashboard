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
    <div class="header-left">
        <h2>Tambah Artikel</h2>
    </div>
    <form action="{{ route('artikel.store') }}" method="POST" enctype="multipart/form-data"> <!-- Menambahkan enctype -->
        @csrf
        
        <div class="form-group">
            <label for="image">Upload Gambar</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
        </div>

        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" autocomplete="off" required>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <input type="text" name="keterangan" id="keterangan" class="form-control" autocomplete="off" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" autocomplete="off" required></textarea>
        </div>

        <div class="form-group">
            <label for="tds">Upload TDS (PDF)</label>
            <input type="file" name="tds" id="tds" class="form-control" accept="application/pdf">
        </div>

        <h4>Detail Produk</h4>
        <div id="detailProdukContainer">
            <div class="detail-product">
                <div class="form-group">
                    <label for="subjudul_0">Subjudul</label>
                    <input type="text" name="subjudul[]" id="subjudul_0" class="form-control" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="isi_0">Isi</label>
                    <textarea name="isi[]" id="isi_0" class="form-control" required autocomplete="off"></textarea>
                </div>
            </div>
        </div>

        <button type="button" id="addDetail" class="btn btn-secondary">Tambah Subjudul</button>
        <button type="submit" class="btn btn-primary">Simpan Artikel</button>
    </form>
</div>

<script>
    let detailIndex = 1; // Incremental index for detail products
    document.getElementById('addDetail').addEventListener('click', function() {
        var container = document.getElementById('detailProdukContainer');
        var newDetail = document.createElement('div');
        newDetail.classList.add('detail-product');
        newDetail.innerHTML = `
            <div class="form-group">
                <label for="subjudul_${detailIndex}">Subjudul</label>
                <input type="text" name="subjudul[]" id="subjudul_${detailIndex}" class="form-control" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="isi_${detailIndex}">Isi</label>
                <textarea name="isi[]" id="isi_${detailIndex}" class="form-control" required autocomplete="off"></textarea>
            </div>
        `;
        container.appendChild(newDetail);
        detailIndex++; // Increment index for the next detail
    });
</script>
@endsection