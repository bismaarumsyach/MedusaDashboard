@extends('layouts.appSA')

@section('title', 'Hitung Auxiliary')
<style>
/* CSS untuk form auxiliary */
form {
    background-color: #f0f8ff; /* Warna latar belakang biru muda */
    border-radius: 8px; /* Sudut yang melengkung untuk tampilan elegan */
    padding: 20px; /* Jarak di dalam form */
    margin: 20px; /* Jarak luar form */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Bayangan lembut */
    max-width: 100%; /* Maksimal lebar form */
    overflow: hidden; /* Menyembunyikan elemen yang melampaui batas */
}

/* Gaya untuk form container */
.form-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px; /* Jarak antar elemen form */
}

/* Gaya untuk label dan elemen input/select */
.form-container div {
    flex: 1 1 100%; /* Membuat setiap elemen form memanfaatkan lebar penuh */
    display: flex;
    flex-direction: column; /* Mengatur label di atas input */
}

/* Gaya untuk label */
form label {
    font-weight: bold;
    margin-bottom: 5px;
    color: #333; /* Warna teks label */
}

/* Gaya untuk elemen input dan select */
form select, form input {
    width: 100%; /* Lebar penuh untuk input dan select */
    padding: 10px;
    border: 1px solid #ccc; /* Border tipis */
    border-radius: 4px; /* Sudut yang melengkung */
    margin-bottom: 10px; /* Jarak bawah antar elemen */
}

/* Gaya untuk tombol */
form button {
    background-color: #87ceeb; /* Warna biru langit */
    color: white; /* Teks putih */
    padding: 10px 20px; /* Jarak dalam tombol */
    border: none; /* Menghilangkan border default */
    border-radius: 4px; /* Sudut yang melengkung */
    cursor: pointer; /* Menunjukkan pointer saat hover */
    font-size: 16px; /* Ukuran font */
    transition: background-color 0.3s; /* Transisi untuk efek hover */
}

form button:hover {
    background-color: #4682b4; /* Warna biru gelap saat hover */
}

/* Gaya untuk form di laptop (horizontal) */
@media (min-width: 768px) {
    .form-container {
        flex-wrap: nowrap; /* Mengatur elemen form agar tidak membungkus */
    }
    .form-container div {
        flex: 1; /* Membuat setiap elemen memanfaatkan lebar yang tersedia */
        margin-right: 15px; /* Jarak antar elemen form */
    }
    .form-container div:last-child {
        margin-right: 0; /* Menghapus margin kanan pada elemen terakhir */
    }
    form button {
        flex: 0 0 auto; /* Membuat tombol tidak meluas */
        margin-top: 0; /* Menghapus margin atas */
    }
}


</style>
@section('content')
<div class="containertable">
    <h1>Hitung Auxiliary</h1>

    <!-- Form untuk memilih produk dan input volume -->
    <form action="{{ route('auxiliary.calculate') }}" method="POST">
        @csrf
        <label for="kode_produk">Pilih Produk Utama:</label>
        <select name="kode_produk" id="kode_produk" required>
            <option value="" disabled {{ old('kode_produk', $kodeProdukUtama ?? '') == '' ? 'selected' : '' }}>Pilih material auxiliary</option>
            @foreach($produks as $produk)
                <option value="{{ $produk->kode_produk }}" {{ old('kode_produk', $kodeProdukUtama ?? '') == $produk->kode_produk ? 'selected' : '' }}>
                    {{ $produk->kode_produk }}
                </option>
            @endforeach
        </select>

        <label for="volume">Volume (cc):</label>
        <input type="number" name="volume" id="volume" value="{{ old('volume', $volume ?? '') }}" required>

        <label for="keterangan">Keterangan:</label>
        <select name="keterangan" id="keterangan">
            @if(isset($availableKeterangan) && $availableKeterangan->isNotEmpty())
                @foreach($availableKeterangan as $ket)
                    <option value="{{ $ket }}" {{ old('keterangan', $keterangan ?? '') == $ket ? 'selected' : '' }}>
                        {{ $ket }}
                    </option>
                @endforeach
            @else
                <option value="" {{ old('keterangan', $keterangan ?? '') == '' ? 'selected' : '' }}>Tidak ada keterangan</option>
            @endif
        </select>

        <button type="submit">Hitung</button>
    </form>

    @if(isset($hasil))
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Volume (cc)</th>
                    <th>Berat (gram)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil as $item)
                <tr>
                    <td>{{ $item['keterangan1'] }}</td>
                    <td>{{ number_format($item['cc'], 2) }} cc</td>
                    <td>{{ number_format($item['gram'], 2) }} gram</td>
                </tr>
                @endforeach
                <tr>
                    <td style="text-align: center;"><strong>Total</strong></td>
                    <td style="text-align: left;"><strong>{{ number_format($totalCc, 2) }} cc</strong></td>
                    <td style="text-align: left;"><strong>{{ number_format($totalGram, 2) }} gram</strong></td>
                </tr>
            </tbody>
        </table>
    @endif
</div>

    <!-- Tempatkan kode JavaScript di sini -->
    <script>
        document.getElementById('kode_produk').addEventListener('change', function () {
            var kodeProdukUtama = this.value;
            var keteranganDropdown = document.getElementById('keterangan');
            keteranganDropdown.innerHTML = '';

            fetch(`/get-keterangan/${kodeProdukUtama}`)
                .then(response => response.json())
                .then(data => {
                    if (data.keterangan.length > 0) {
                        data.keterangan.forEach(function(ket) {
                            var option = document.createElement('option');
                            option.value = ket;
                            option.text = ket;
                            if (ket === 'Sanding') {
                                option.selected = true;
                            }
                            keteranganDropdown.add(option);
                        });
                    } else {
                        var option = document.createElement('option');
                        option.value = '';
                        option.text = 'Tidak ada keterangan';
                        keteranganDropdown.add(option);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
@endsection
