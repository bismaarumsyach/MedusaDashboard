@extends('layouts.appSA')

@section('title')
<style>
    h3 {
    color: var(--heading-color);
    font-family: var(--heading-font);
    font-size: 18px;
    font-weight: 700;
    }
</style>

@section('content')
    <div class="containertable">
        <h1>Data Detail Formula</h1>
        <table>
            <tbody>
                <tr>
                    <td>Warna</td>
                    <td>:</td>
                    <td>{{ $formula->warna->nama_warna }} ({{ $formula->warna->kode_warna }})</td>
                </tr>
                <tr>
                    <td>Mobil</td>
                    <td>:</td>
                    <td>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</td>
                </tr>
                <tr>
                    <td>Varian</td>
                    <td>:</td>
                    <td>{{ $formula->varian }}</td>
                </tr>
                <tr>
                    <td>Tahun (formula)</td>
                    <td>:</td>
                    <td>{{ $formula->tahunformula }}</td>
                </tr>
                <tr>
                    <td>Pratinjau</td>
                    <td>:</td>
                    <td style="display: flex; align-items: center; justify-content: left;">
                        <div style="margin-top: 10px; width: 70px; height: 70px; background-color: {{ $formula->RGBA }}; border: 1px solid #000;"></div> 
                </tr>
                <tr>
                    <td>
                        <a href="{{ route('formula.ubahpratinjau', $formula->id) }}" class="btn btn-primary">
                            <img src="{{ asset('import/assets/img/wheel.png') }}" style="width: 20px; height: 20px;">
                            Pratinjau
                        </a>
                        
                    </td>
                </tr>
                <tr>
                    <td>
                        <button type="button" class="btn btn-success mt-2 btn-small" data-toggle="modal" data-target="#addDetailModal" data-idformula="{{ $formula->id }}">
                            <i class="fas fa-plus"></i> Tambah Komponen
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Tampilkan tabel berdasarkan idcoat -->
        @foreach($detailFormula as $idcoat => $details)
            <h3>{{ optional($details->first()->coat)->jeniscoat }}</h3>
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Komponen</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $detail)
                        <tr>
                            <td>{{ $detail->produk->kode_produk }} ({{ optional($detail->coat)->jeniscoat }})</td>
                            <td>{{ number_format($detail->jumlahdlmgr, 2, ',', '.') }} gr</td>
                            <td>
                                <button class="btn btn-danger btn-small" onclick="confirmDelete({{ $detail->idformula }}, '{{ $detail->kode_produk }}', {{ $detail->idcoat }})">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <div class="mt-3">
            <a href="{{ route('myownformula.index') }}" class="btn btn-primary">Selesai</a>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addDetailModal" tabindex="-1" aria-labelledby="addDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addDetailModalLabel">Tambah Komponen</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addDetailForm" action="{{ route('tambahkomponen') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="idformula" value="{{ $formula->id }}">
                        <div class="mb-3">
                            <label for="kode_produk" class="form-label">Kode Produk</label>
                            <select class="form-select" id="kode_produk" name="kode_produk" required>
                                <option selected disabled>Pilih Kode Produk</option>
                                @foreach ($produk as $produkItem)
                                    <option value="{{ $produkItem->kode_produk }}">{{ $produkItem->kode_produk }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="idcoat" class="form-label">ID Coat</label>
                            <select class="form-select" id="idcoat" name="idcoat">
                                <option value="" >Pilih ID Coat (Opsional)</option>
                                @foreach ($coats as $coat)
                                    <option value="{{ $coat->id }}">{{ $coat->jeniscoat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlahdlmgr" class="form-label">Jumlah (gram)</label>
                            <input type="text" class="form-control" id="jumlahdlmgr" name="jumlahdlmgr" required pattern="\d+([.,]\d{1,2})?" title="angka dibelakang koma maksimal 2" autocomplete="off">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('jumlahdlmgr').addEventListener('input', function (event) {
            let value = event.target.value.replace(',', '.'); // Gantikan koma dengan titik
            event.target.value = value;
        });
    </script>

    <script>
        function confirmDelete(idformula, kode_produk, idcoat) {
            if (confirm("Apakah anda yakin untuk menghapus ini?")) {
                // Kirim permintaan penghapusan melalui form tersembunyi
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = "/hapusdetailformula"; // Sesuaikan dengan rute penghapusan

                var token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = '{{ csrf_token() }}'; // Laravel CSRF Token

                var idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'idformula';
                idInput.value = idformula;

                var kodeInput = document.createElement('input');
                kodeInput.type = 'hidden';
                kodeInput.name = 'kode_produk';
                kodeInput.value = kode_produk;

                var coatInput = document.createElement('input');
                coatInput.type = 'hidden';
                coatInput.name = 'idcoat';
                coatInput.value = idcoat ? idcoat : '';

                form.appendChild(token);
                form.appendChild(idInput);
                form.appendChild(kodeInput);
                form.appendChild(coatInput);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection
