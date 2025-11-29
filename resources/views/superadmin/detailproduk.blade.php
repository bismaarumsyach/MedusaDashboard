@extends('layouts.appSA')

@section('title')

@section('content')
<main class="main">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-12">
                <h1>{{ htmlspecialchars($artikel->judul) }}</h1>
                <p>{{ htmlspecialchars($artikel->keterangan) }}</p>
                
                @foreach ($dproducts as $detail)
                    <h2>{{ htmlspecialchars($detail->subjudul) }}</h2>
                    <ul>
                        @foreach (explode("\n", $detail->isi) as $item)
                            <li>{{ htmlspecialchars(trim($item)) }}</li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </div>
</main>
@endsection