@extends('layouts.appSA')
<style>
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 5px;
    }

    .header-left {
        display: flex;
    }

    .header-left h2 {
        margin: 0;
    }

    .header-left .btn {
        margin-top: 10px;
    }

    .header-right {
        display: flex;
        align-items: center;
    }

    .search01 {
        display: flex;
        align-items: center;
    }

    .search-container {
        max-width: 200px;
        padding: 5px;
        font-size: 14px;
        border-radius: 4px;
        margin-right: 5px;
    }

    .searchButton01 {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }

    .searchButton01 .icon {
        width: 20px;
        height: 20px;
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

    textarea.form-control {
        font-size: 14px; /* Ukuran default untuk teks dalam textarea */
        padding: 10px; /* Padding dalam textarea untuk kenyamanan */
    }

    textarea::placeholder {
        font-size: 14px; /* Ukuran default untuk placeholder */
        color: #888;
    }

    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-right {
            width: 100%;
            margin-top: 10px;
        }

        .search-container {
            width: 100%;
        }

        .styled-table th,
        .styled-table td {
            font-size: 12px;
        }

        textarea.form-control {
            font-size: 12px; /* Ukuran lebih kecil untuk perangkat seluler */
        }

        textarea::placeholder {
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        textarea.form-control {
            font-size: 10px; /* Ukuran lebih kecil lagi untuk perangkat yang sangat kecil */
        }

        textarea::placeholder {
            font-size: 10px;
        }
    }
</style>

@section('content')
<div class="containertable">
    <div class="header-container">
        <div class="header-left">
            <h2>Validasi Formula</h2>
        </div>
        <div class="header-right"></div>
    </div>
    
    <div class="table-responsive">
        @if ($formulas->isEmpty())
            <p>Tidak ada formula untuk divalidasi.</p>
        @else
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pembuat</th>
                    <th>Warna</th>
                    <th>Mobil</th>
                    <th>Varian</th>
                    <th>Status</th>
                    <th>Lihat</th>
                    <th>Status Validasi</th>
                    <th>Pratinjau</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($formulas as $formula)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ optional($formula->user)->username }}</td>
                        <td>{{ $formula->warna->nama_warna }} ({{ $formula->warna->kode_warna }})</td>
                        <td>{{ $formula->mobil->merek }} {{ $formula->mobil->model }}</td>
                        <td>{{ $formula->varian }}</td>
                        <td>{{ $formula->status }}</td>
                        <td>
                            <a href="{{ route('formula.open', ['id' => $formula->id]) }}" class="btn btn-primary btn-small">Lihat</a>
                        </td>
                        <td>
                            @if ($formula->status === 'Menunggu validasi')
                                <form action="{{ route('formula.validate', $formula->id) }}" method="POST" onsubmit="return validateForm({{ $formula->id }})">
                                    @csrf
                                    <select name="status" id="status-{{ $formula->id }}" onchange="toggleKeterangan({{ $formula->id }}, this.value)">
                                        <option value="" disabled selected>Pilih status</option>
                                        <option value="Disetujui">Setujui</option>
                                        <option value="Ditolak">Tolak</option>
                                    </select>
                        </td>
                        <td style="display: flex; align-items: center; justify-content: center;">
                            <div style="width: 50px; height: 30px; background-color: {{ $formula->RGBA }}; border: 1px solid #000;"></div>
                        </td>
                        <td>
                                    <textarea name="keterangan" id="keterangan-{{ $formula->id }}" class="form-control" style="display: none;" placeholder="Masukkan keterangan..."></textarea>
                        </td>
                        <td>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            @else
                                <p>{{ $formula->status }}</p>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

<script>
    function toggleKeterangan(id, value) {
        const keterangan = document.getElementById('keterangan-' + id);
        if (value === 'Disetujui' || value === 'Ditolak') {
            keterangan.style.display = 'block';
        } else {
            keterangan.style.display = 'none';
        }
    }

    function validateForm(id) {
        const status = document.getElementById('status-' + id).value;
        if (!status) {
            alert('Silahkan pilih status validasi dahulu');
            return false; // Mencegah pengiriman form
        }
        return true; // Lanjutkan pengiriman form jika valid
    }
</script>


@endsection
