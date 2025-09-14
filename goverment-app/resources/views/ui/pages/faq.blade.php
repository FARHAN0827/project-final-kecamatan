@extends('ui.layouts.base')

@section('title', 'Faq')

@section('content')
  <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">FAQ</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          @foreach ($faqs as $faq )
            <div class="col-lg-12">
            <h2 class="about-title">{{ $faq->pertanyaan}}</h2>
            <p class="about-description">{{ $faq->jawaban}}</p>
          </div>
          @endforeach
        </div>

      </div>

    </section><!-- /About Section -->
@endsection