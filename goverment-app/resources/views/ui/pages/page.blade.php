@extends('ui.layouts.base')

@section('title' , 'Informasi')

@section('content')
 <!-- Page Title -->
    <div class="page-title position-relative">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Show All Informasi Kecamatan</li>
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
                @foreach ($pages as $page )
                <div class="col-lg-6">
                  <article>

                    <div class="post-img">
                      <img src="{{ asset('storage/'. $page->gambar) }}" alt="{{ $page->judul }}" class="img-fluid">
                    </div>

                    <h2 class="title">
                      <a href="{{ route('page.detail' , $page->slug) }}">{{ $page->judul}}</a>
                    </h2>

                    <div class="d-flex align-items-center">
                      <div class="post-meta">
                        <p class="post-date">
                          <time datetime="2022-01-01">{{ $page->created_at->format('M d, Y') }}</time>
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