@extends('layouts.appA')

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
        </tbody>
    </table>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mt-2" id="myTab" role="tablist">
        @foreach($groupedDetails as $idcoat => $details)
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $idcoat ?? 'null' }}" data-bs-toggle="tab" href="#content-{{ $idcoat ?? 'null' }}" role="tab" aria-controls="content-{{ $idcoat ?? 'null' }}" aria-selected="true">
                    @if(is_null($idcoat)) No Coat @elseif($idcoat == 1) Undercoat @elseif($idcoat == 2) Topcoat @endif
                </a>
            </li>
        @endforeach
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="myTabContent">
        @foreach($groupedDetails as $idcoat => $details)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="content-{{ $idcoat ?? 'null' }}" role="tabpanel" aria-labelledby="tab-{{ $idcoat ?? 'null' }}">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Komponen</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($details as $detail)
                            <tr>
                                <td>{{ $detail->produk->kode_produk }} ({{ optional($detail->produk)->warna_cat }})</td>
                                <td>{{ number_format($detail->jumlahdlmgr, 2, ',', '.') }} gr</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="text-center"><strong>Total</strong></td>
                            <td><strong>{{ number_format($details->sum('jumlahdlmgr'), 2, ',', '.') }} gr</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>

    <form action="{{ url('/formulaA/' . $id) }}" method="GET" onsubmit="return formatInput()">
        <div class="input-group">
            <label for="amount">Masukkan jumlah yang diinginkan</label>
            <input type="text" id="amount" name="amount" placeholder="Masukkan jumlah" autocomplete="off" required value="{{ request('amount') }}">
            
            <select id="unit" name="unit" required>
                <option value="" disabled {{ request('unit') ? '' : 'selected' }}>Pilih satuan</option>
                <option value="liter" {{ request('unit') == 'liter' ? 'selected' : '' }}>Liter</option>
                <option value="gram" {{ request('unit') == 'gram' ? 'selected' : '' }}>Gram</option>
            </select>
            
            <!-- Tambahkan input tersembunyi untuk layer -->
            <input type="hidden" name="layer" value="{{ request('layer') ?? 'undercoat' }}">
            
            <button type="submit">Go</button>
        </div>
    </form>
</div>

<script>
    function formatInput() {
        var amountInput = document.getElementById('amount');
        amountInput.value = amountInput.value.replace(',', '.');
        return true;
    }
</script>
@endsection
