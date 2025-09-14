@extends('ui.layouts.base')

@section('title', 'Kelurahan Taman - Kecamatan Taman Kota Madiun')

@section('content')
<!-- Blog Hero Section -->
    <section id="blog-hero" class="blog-hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

       <div class="blog-grid">
          <!-- Featured Kegiatan (Large) -->
          @if($kegiatans->count() > 0)
              <article class="blog-item featured" data-aos="fade-up">
                  <img src="{{ asset('storage/' . $kegiatans[0]->gambar) }}" alt="{{ $kegiatans[0]->nama_kegiatan }}" class="img-fluid">
                  <div class="blog-content">
                      <div class="post-meta">
                          <span class="date">{{ $kegiatans[0]->waktu->format('M d, Y') }}</span>
                          <span class="category">{{ $kegiatans[0]->lokasi }}</span>
                      </div>
                      <h2 class="post-title">
                          <a href="{{ route('kegiatan.detail', $kegiatans[0]->id) }}" title="{{ $kegiatans[0]->nama_kegiatan }}">
                              {{ $kegiatans[0]->nama_kegiatan }}
                          </a>
                      </h2>
                  </div>
              </article>
          @endif

          <!-- Regular Kegiatan -->
          @foreach($kegiatans->slice(1) as $index => $kegiatan)
              <article class="blog-item" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                  <img src="{{ asset('storage/' . $kegiatan->gambar) }}" alt="{{ $kegiatan->nama_kegiatan }}" class="img-fluid">
                  <div class="blog-content">
                      <div class="post-meta">
                          <span class="date">{{ $kegiatan->waktu->format('M d, Y') }}</span>
                          <span class="category">{{ $kegiatan->lokasi }}</span>
                      </div>
                      <h3 class="post-title">
                          <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" title="{{ $kegiatan->nama_kegiatan }}">
                              {{ $kegiatan->nama_kegiatan }}
                          </a>
                      </h3>
                  </div>
              </article>
          @endforeach
      </div>

      </div>

    </section><!-- /Blog Hero Section -->

    <!-- Featured Posts Section -->
   <!-- Featured Posts Section -->
<section id="featured-posts" class="featured-posts section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Update Berita Terbaru</h2>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="blog-posts-slider swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 800,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": 3,
          "spaceBetween": 30,
          "breakpoints": {
            "320": {
              "slidesPerView": 1,
              "spaceBetween": 20
            },
            "768": {
              "slidesPerView": 2,
              "spaceBetween": 20
            },
            "1200": {
              "slidesPerView": 3,
              "spaceBetween": 30
            }
          }
        }
      </script>

      <div class="swiper-wrapper">
        @foreach($beritas as $berita)
        <div class="swiper-slide">
          <div class="blog-post-item">
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
            <div class="blog-post-content">
              <div class="post-meta">
                <span><i class="bi bi-person"></i> {{ $berita->user->name ?? 'Admin' }}</span>
                <span><i class="bi bi-clock"></i> {{ $berita->created_at->format('M d, Y') }}</span>
              </div>
              <h2><a href="">{{ Str::limit($berita->judul, 20) }}</a></h2>
              <p>{{ Str::limit($berita->konten, 150) }}</p>
              <a href="{{ route('berita.detail', $berita->slug) }}" class="read-more">Read More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div><!-- End slide item -->
        @endforeach
      </div>

    </div>

  </div>

</section><!-- /Featured Posts Section -->

    <!-- Category Section Section -->
    <section id="category-section" class="category-section section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Informasi Resmi Kecamatan</h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <!-- Featured Posts -->
        <div class="row gy-4 mb-4">
          @foreach ($pages as $page)
            <div class="col-lg-4">
            <article class="featured-post">
              <div class="post-img">
                <img src="{{ 'storage/'. $page->gambar }}" alt="{{ $page->judul }}" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <div class="author-meta">
                    <span class="author-name">Admin</span>
                    <span class="post-date">{{ $page->created_at->format('M d, Y') }}</span>
                  </div>
                </div>
                <h2 class="title">
                  <a href="{{ route('page.detail', $page->slug) }}">{{ $page->judul}}</a>
                </h2>
              </div>
            </article>
          </div>
          @endforeach
          

        </div>
      </div>

    </section><!-- /Category Section Section -->

@endsection