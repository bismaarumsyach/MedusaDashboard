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
            <h2>Data Mobil</h2>

        </div>
        
        <div class="header-right">
            <form method="GET" action="{{ route('mobil.index') }}" class="search01">
                <input class="search-container form-control" type="text" name="search" value="{{ $search }}" placeholder="Cari..." autocomplete="off">
                <button type="submit" class="searchButton01">
                    <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
                </button>
            </form>
        </div>
    </div>
    <div>
        <a href="{{ route('mobil.create', ['redirect' => 'datamobil']) }}" class="btn btn-success mb-0 btn-small">
            <i class="fas fa-plus"></i> Tambah Data Mobil
        </a>
    </div>
    <div>
        <button id="deleteMerekBtn" class="btn btn-warning mb-0 btn-small mt-2">
            <i class="fas fa-trash-alt"></i> Hapus Merek
        </button>
        <button id="deleteModelBtn" class="btn btn-warning mb-0 btn-small mt-2">
            <i class="fas fa-trash-alt"></i> Hapus Model
        </button>
    </div>

    <!-- Modal untuk Hapus Merek -->
    <div class="modal fade" id="deleteMerekModal" tabindex="-1" role="dialog" aria-labelledby="deleteMerekModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteMerekModalLabel">Hapus Merek</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="deleteMerekForm">
                    @csrf
                    <div class="form-group">
                        <label for="merek">Pilih Merek:</label>
                        <select id="merek" name="merek" class="form-control">
                            @foreach ($mereks as $merek)
                                <option value="{{ $merek->merek }}">{{ $merek->merek }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Hapus model -->
<div class="modal fade" id="deleteModelModal" tabindex="-1" role="dialog" aria-labelledby="deleteModelModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModelModalLabel">Hapus model</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="deleteModelForm">
                @csrf
                <div class="form-group">
                    <label for="model">Pilih model:</label>
                    <select id="model" name="model" class="form-control">
                        @foreach ($models as $model)
                            <option value="{{ $model->model }}">{{ $model->model }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Hapus</button>
            </form>
        </div>
    </div>
</div>
</div>
        
    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Merek Mobil</th>
                    <th>Model Mobil</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($mobils as $index => $mobil)
            <tr>
                <td>{{ ($mobils->currentPage() - 1) * $mobils->perPage() + $index + 1 }}</td>
                <td>{{ $mobil->merek }}</td>
                <td>{{ $mobil->model }}</td>
                <td>
                    <button class="btn btn-danger btn-small" data-id="{{ $mobil->id }}" data-page="{{ $mobils->currentPage() }}">Hapus</button>    
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $mobils->appends(['search' => $search])->links('vendor.custom') }}
    </div>
</div>
    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.btn-danger').on('click', function() {
        if (confirm('Apakah Anda yakin ingin menghapus mobil ini?')) {
            var mobilId = $(this).data('id');
            var currentPage = $(this).data('page');
            
            $.ajax({
                url: '{{ url('/datamobil') }}/' + mobilId + '?page=' + currentPage,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    alert('Data mobil berhasil dihapus');
                    location.reload(); // Reload page to reflect changes
                },
                error: function(response) {
                    alert('Masih ada formula untuk jenis mobil ini, silahkan hapus dahulu (formula) di menu "Data Formula"')
                }
            });
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        // Menampilkan modal saat tombol di klik
        $('#deleteMerekBtn').click(function() {
            $('#deleteMerekModal').modal('show');
        });

        // Menangani form penghapusan
        $('#deleteMerekForm').submit(function(e) {
            e.preventDefault();
            let merek = $('#merek').val();

            $.ajax({
                url: '/hapus-merek/' + merek,
                type: 'DELETE',
                data: {
                    _token: $('input[name="_token"]').val()
                },
                success: function(response) {
                    alert('Data merek berhasil dihapus');
                    location.reload(); // Reload halaman untuk melihat perubahan
                },
                error: function(xhr) {
                    alert('Merek ini masih ada dalam data mobil silahkan hapus data mobil terlebih dahulu');
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Menampilkan modal saat tombol di klik
        $('#deleteModelBtn').click(function() {
            $('#deleteModelModal').modal('show');
        });

        // Menangani form penghapusan
        $('#deleteModelForm').submit(function(e) {
            e.preventDefault();
            let model = $('#model').val();

            $.ajax({
                url: '/hapus-model/' + model,
                type: 'DELETE',
                data: {
                    _token: $('input[name="_token"]').val()
                },
                success: function(response) {
                    alert('Data model berhasil dihapus');
                    location.reload(); // Reload halaman untuk melihat perubahan
                },
                error: function(xhr) {
                    alert('Model ini masih ada dalam data mobil silahkan hapus data mobil terlebih dahulu');
                }
            });
        });
    });
</script>

@endsection
