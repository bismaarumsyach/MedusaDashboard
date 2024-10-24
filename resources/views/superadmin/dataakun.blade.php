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
            <h2>Data Akun</h2>

        </div>
        
        <div class="header-right">
            <form method="GET" action="{{ route('akun.index') }}" class="search01">
                <input class="search-container form-control" type="text" name="search" value="{{ $search }}" placeholder="Cari..." autocomplete="off">
                <button type="submit" class="searchButton01">
                    <img src="{{ asset('import/assets/img/searchicon.png') }}" alt="Search Icon" class="icon">
                </button>
            </form>
        </div>
    </div>
    <div>
        <a href="#" class="btn btn-success mb-0 btn-small" data-bs-toggle="modal" data-bs-target="#tambahAkunModal">
            <i class="fas fa-plus"></i> Tambah Akun
        </a>        
    </div>
    
    
    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Lokasi Kerja</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($akun as $index => $user)
            <tr>
                <td>{{ ($akun->currentPage() - 1) * $akun->perPage() + $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->tempat_kerja }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <button class="btn {{ $user->status === 'aktif' ? 'btn-warning' : 'btn-success' }} btn-small toggle-status" data-id="{{ $user->id }}" data-status="{{ $user->status }}">
                        {{ $user->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                    <button class="btn btn-danger btn-small" data-id="{{ $user->id }}" data-page="{{ $akun->currentPage() }}">Hapus</button>    
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        <div class="modal fade" id="tambahAkunModal" tabindex="-1" aria-labelledby="tambahAkunModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahAkunModalLabel">Tambah Akun Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="form-tambah-akun" method="POST" action="{{ route('akun.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" autocomplete="off" required>
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" autocomplete="off" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" autocomplete="off" required>
                            </div>
                            <div class="mb-3">
                                <label for="tempat_kerja" class="form-label">Lokasi Kerja</label>
                                <input type="text" class="form-control" id="tempat_kerja" name="tempat_kerja" placeholder="Masukkan lokasi kerja" autocomplete="off" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="" disabled selected>Pilih peran pengguna</option>
                                    <option value="super_admin">Super Admin</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
            document.getElementById('togglePassword').addEventListener('click', function () {
                const passwordField = document.getElementById('password');
                const passwordFieldType = passwordField.getAttribute('type');
        
                if (passwordFieldType === 'password') {
                    passwordField.setAttribute('type', 'text');
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    passwordField.setAttribute('type', 'password');
                    this.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });
        </script>
        
    </div>
    <div class="pagination">
        {{ $akun->appends(['search' => $search])->links('vendor.custom') }}
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>
$(document).ready(function() {
    // Menghapus akun
    $('.btn-danger').on('click', function() {
        if (confirm('Apakah Anda yakin ingin menghapus akun ini?')) {
            var userId = $(this).data('id');
            var currentPage = $(this).data('page');
            
            $.ajax({
                url: '{{ url('/dataakun') }}/' + userId + '?page=' + currentPage,
                type: 'POST', // Use POST instead of DELETE
                contentType: 'application/json', // Send data as JSON
                dataType: 'json', // Expect JSON response
                data: JSON.stringify({ _token: '{{ csrf_token() }}', _method: 'DELETE' }), // Add _method to fake DELETE
                success: function(response) {
                    alert('Akun berhasil dihapus');
                    location.reload();
                },
                error: function(response) {
                    alert('role super_admin tidak dapat dihapus');
                }
            });
        }
    });



    // Menambah akun
    $('#form-tambah-akun').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);
        $.ajax({
            type: 'POST',
            url: form.attr('action'),
            data: form.serialize(),
            success: function(response) {
                alert('Akun berhasil ditambahkan');
                $('#tambahAkunModal').modal('hide');
                location.reload();
            },
            error: function(response) {
                alert('Terjadi kesalahan, silakan coba lagi.');
            }
        });
    });

    // Toggle status akun
    $('.toggle-status').on('click', function() {
        var userId = $(this).data('id');
        
        $.ajax({
            url: '{{ url('/dataakun/toggle-status') }}/' + userId,
            type: 'POST', // Use POST instead of PATCH
            contentType: 'application/json', // Ensure content is sent as JSON
            dataType: 'json', // Expected data format from server
            data: JSON.stringify({ _token: '{{ csrf_token() }}', _method: 'PATCH' }), // Add _method to fake PATCH
            success: function(response) {
                alert(response.message);
                location.reload();
            },
            error: function(response) {
                alert('Super admin tidak bisa di nonaktifkan.');
            }
        });
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>


@endsection
