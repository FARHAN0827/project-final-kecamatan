@extends('ui.layouts.base')

@section('title', 'Kegiatan | Detail')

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
                @if($kegiatan->gambar)
                  <img src="{{ asset('storage/' .$kegiatan->gambar) }}" alt="Featured blog image" class="img-fluid" loading="lazy">
                @endif
                  <div class="meta-overlay">
                    <div class="meta-categories">
                      <span class="reading-time"><i class="bi bi-clock"></i>{{ $kegiatan->tanggal->format('M d, Y') }}</span>
                      <span class="reading-time ms-3"><i class="bi bi-geo-alt"></i>{{ $kegiatan->lokasi}}</span>
                    </div>
                  </div>
                </div>

                <div class="article-content" data-aos="fade-up" data-aos-delay="100">
                  <div class="content-header">
                    <h1 class="title">{{ $kegiatan->nama_kegiatan }}</h1>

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
                      {{ $kegiatan->deskripsi }}
                    </p>

                    <h6 class="text-center mt-4">
                        Dokumentasi Kegiatan
                    </h6>

                        <div class="hero-img" data-aos="zoom-in">
                            @if($kegiatan->media->count() > 0)
                                <div class="row g-3">
                                    @foreach($kegiatan->media as $media)
                                        <div>
                                            @if($media->jenis == 'foto')
                                                <img src="{{ asset('storage/' . $media->file_path) }}" 
                                                     alt="{{ $media->judul }}" 
                                                     class="img-fluid rounded"
                                                     loading="lazy">
                                            @elseif($media->jenis == 'video')
                                                <div class="ratio ratio-16x9">
                                                    <iframe src="{{ $media->file_path }}" 
                                                            title="{{ $media->judul }}" 
                                                            frameborder="0" 
                                                            allowfullscreen></iframe>
                                                </div>
                                            @endif
                                            <div class="media-caption mt-2">
                                                <small>{{ $media->judul }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">
                                    Tidak ada media dokumentasi untuk kegiatan ini
                                </div>
                            @endif
                        </div>
                  </div>
                </div>

              </article>

            </div>
          </section><!-- /Blog Details Section -->


        </div>


      </div>
    </div>
@push('styles')
<style>
    .media-gallery img {
        transition: transform 0.3s ease;
        height: 250px;
        width: 100%;
        object-fit: cover;
    }
    .media-gallery img:hover {
        transform: scale(1.02);
    }
    .media-caption {
        color: #6c757d;
        font-size: 0.9rem;
    }
    .meta-info {
        color: #6c757d;
        margin-top: 0.5rem;
    }
</style>
@endpush
@endsection