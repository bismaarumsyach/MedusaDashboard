@extends('layouts.appSA')

@section('title')
<style>
    .download-link {
    color: #000000; /* Black color */
    text-decoration: none; /* Removes the underline */
    font-weight: bold; /* Makes the link text bold */
    transition: color 0.3s ease; /* Smooth transition for hover effect */
    }

    .download-link:hover {
    color: #333333; /* Dark gray on hover for a subtle effect */
    text-decoration: underline; /* Adds underline on hover */
    }


</style>
@section('content')
<main class="main">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2></h2>
        <p>Our Products</p>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="row">
            @foreach ($products as $index => $product)
                <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                    <div class="course-item">
                        <img src="{{ asset($product->image) }}" class="img-fluid" alt="{{ htmlspecialchars($product->judul) }}">
                        <div class="course-content ml-3">
                            <h3>
                                <a href="{{ route('artikel.show', $product->id) }}">
                                    {{ htmlspecialchars($product->judul) }}
                                </a>
                            </h3>
                            <p class="description">{{ htmlspecialchars($product->deskripsi) }}</p>
                            @if ($product->tds) <!-- Check if TDS URL is not null -->
                            <a href="{{ asset($product->tds) }}" target="_blank" class="download-link">Lihat TDS</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</main>
@endsection
