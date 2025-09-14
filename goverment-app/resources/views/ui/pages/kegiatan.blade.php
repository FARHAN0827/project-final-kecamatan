@extends('ui.layouts.base')

@section('title' , 'Kegiatan')

@section('content')
 <!-- Page Title -->
    <div class="page-title position-relative">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Show All Kegiatan</li>
          </ol>
        </nav>
        </div>
    </div><!-- End Page Title -->

    <div class="container">
      <div class="row">
        <div class="col-lg-12">

          <!-- Category Postst Section -->
          <section id="category-postst" class="category-postst section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
              <div class="row gy-4">
                @foreach ($kegiatans as $kegiatan )
                <div class="col-lg-6">
                  <article>

                    <div class="post-img">
                      <img src="{{ asset('storage/'. $kegiatan->gambar) }}" alt="{{ $kegiatan->nama_kegiatan }}" class="img-fluid">
                    </div>

                    <p class="post-category">{{ $kegiatan->lokasi}}</p>

                    <h2 class="title">
                      <a href="{{ route('kegiatan.detail' , $kegiatan->id) }}">{{ $kegiatan->deskripsi}}</a>
                    </h2>

                    <div class="d-flex align-items-center">
                      <div class="post-meta">
                        <p class="post-date">
                          <time datetime="2022-01-01">{{ $kegiatan->waktu->format('M d, Y') }}</time>
                        </p>
                      </div>
                    </div>

                  </article>
                </div><!-- End post list item -->
                 @endforeach

              </div>
            </div>

          </section><!-- /Category Postst Section -->

        </div>

     

      </div>
    </div>
@endsection