@extends('ui.layouts.base')

@section('title', 'Pegawai')

@section('content')
  <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Daftar Pegawai</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Author Profile Section -->
    <section id="author-profile" class="author-profile section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="author-profile-1">

         <div class="row">
                @foreach ($pegawais as $pegawai)
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="author-card" data-aos="fade-up">
                        <div class="author-image">
                            <img src="{{ asset($pegawai->foto ? 'storage/'.$pegawai->foto : 'assets/img/person/person-m-5.webp') }}" 
                                alt="{{ $pegawai->nama }}" class="img-fluid rounded">
                        </div>
                        <div class="author-info">
                            <h2>{{ $pegawai->nama }}</h2>
                            <p class="designation">{{ $pegawai->jabatan }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Author Profile Section -->
@endsection