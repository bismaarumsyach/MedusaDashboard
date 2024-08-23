@extends('layouts.appSA')

@section('content')
<div class="containertable">
    <h2>Tambah Rasio Produk</h2>

    <!-- Form untuk kode produk utama dan keterangan -->
    <form id="rasioForm" method="POST" action="{{ route('auxiliary.store') }}">
        @csrf
        <div class="mb-3">
            <label for="kode_produk_utama" class="form-label">pilih produk yang ingin dibuatkan rasio</label>
            <select name="kode_produk_utama" id="kode_produk_utama" class="form-select" required>
                @foreach($produk as $kode_produk)
                    <option value="{{ $kode_produk }}">{{ $kode_produk }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Opsional" autocomplete="off">
        </div>

        <!-- Tombol untuk membuka modal tambah kode produk pendukung -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPendukungModal">
            Tambah Kode Produk Pendukung
        </button>

        <!-- Tabel untuk menampilkan kode produk pendukung yang baru saja ditambahkan -->
        <table class="styled-table mt-3">
            <thead>
                <tr>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Rasio</th>
                </tr>
            </thead>
            <tbody id="pendukungTableBody">
                <!-- Records will be added here dynamically -->
            </tbody>
        </table>

        <!-- Tombol Selesai -->
        <a href="{{ route('auxiliary.index') }}" class="btn btn-success">Selesai</a>
    </form>
</div>

<!-- Modal untuk menambahkan kode produk pendukung -->
<div class="modal fade" id="addPendukungModal" tabindex="-1" aria-labelledby="addPendukungModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addPendukungForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPendukungModalLabel">Masukkan produk dan rasionya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_produk_pendukung" class="form-label">Kode Produk</label>
                        <select name="kode_produk_pendukung" id="kode_produk_pendukung" class="form-select" required>
                            @foreach($produk as $kode_produk)
                                <option value="{{ $kode_produk }}">{{ $kode_produk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan1" class="form-label">Nama Produk</label>
                        <input type="text" name="keterangan1" id="keterangan1" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="rasio" class="form-label">Rasio</label>
                        <input type="number" name="rasio" id="rasio" class="form-control" step="0.001" placeholder="0.000" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="savePendukungBtn" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('savePendukungBtn').addEventListener('click', function() {
        const kodeProdukPendukung = document.getElementById('kode_produk_pendukung').value;
        const keterangan1 = document.getElementById('keterangan1').value;
        const rasio = document.getElementById('rasio').value;

        // Tambahkan record ke tabel sementara
        const tableBody = document.getElementById('pendukungTableBody');
        const newRow = tableBody.insertRow();
        newRow.innerHTML = `<td>${kodeProdukPendukung}</td><td>${keterangan1}</td><td>${rasio}</td>`;

        // Reset modal fields
        document.getElementById('addPendukungForm').reset();

        // Simpan data ke database melalui AJAX
        fetch('{{ route('auxiliary.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({
                kode_produk_utama: document.getElementById('kode_produk_utama').value,
                keterangan: document.getElementById('keterangan').value,
                kode_produk_pendukung: kodeProdukPendukung,
                keterangan1: keterangan1,
                rasio: rasio
            })
        }).then(response => response.json())
          .then(data => {
              if (data.success) {
                  // Close modal
                  let modal = bootstrap.Modal.getInstance(document.getElementById('addPendukungModal'));
                  modal.hide();
              } else {
                  alert('Error saving data.');
              }
          });
    });
</script>
@endsection

