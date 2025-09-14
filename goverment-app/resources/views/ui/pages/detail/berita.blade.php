@extends('ui.layouts.base')

@section('title', 'Berita | Detail')

@section('content')
 <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Berita Detail</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <div class="container">
      <div class="row">

        <div class="col-lg-12">

          <!-- Blog Details Section -->
          <section id="blog-details" class="blog-details section">
            <div class="container" data-aos="fade-up">

              <article class="article">

                <div class="hero-img" data-aos="zoom-in">
                @if($berita->gambar)
                  <img src="{{ asset('storage/' .$berita->gambar) }}" alt="Featured blog image" class="img-fluid" loading="lazy">
                @endif
                  <div class="meta-overlay">
                    <div class="meta-categories">
                      <span class="reading-time"><i class="bi bi-clock"></i>{{ $berita->published_at->format('M d, Y') }}</span>
                    </div>
                  </div>
                </div>

                <div class="article-content" data-aos="fade-up" data-aos-delay="100">
                  <div class="content-header">
                    <h1 class="title">{{ $berita->judul }}</h1>

                    <div class="author-info">
                      <div class="author-details">
                        <div class="info">
                          <span class="role">Admin</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="content" style="text-align:justify">
                    <p>
                      {{ $berita->konten }}
                    </p>
                  </div>
                </div>

              </article>

            </div>
          </section><!-- /Blog Details Section -->


        </div>


      </div>
    </div>
@endsection