@extends('layouts.main')

@section('title', 'Dokumentasi Sistem PPDB')

@section('content')

    <!-- Hero Section -->
    <section id="hero" class="hero section light-background" style="background-image: url('{{ asset('assets/img/bnn.jpeg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">

      <div class="container position-relative">

        <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
          <h2 style="color: white;">SMK BAKTI NUSANTARA 666</h2>
          <p>Santun Jujur Taat</p>
        </div><!-- End Welcome -->

        <div class="content row gy-4">
          <div class="col-lg-4 d-flex align-items-stretch">
            <div class="why-box" data-aos="zoom-out" data-aos-delay="200">
              <h3>Kenapa sih harus masuk BAKNUS ?</h3>
              <p>
                Karena di SMK BAKTI NUSANTARA 666 ini sudah teruji siswanya, banyak alumni kami yang setelah lulus sekolah menjadi sukses, pengusaha, dan banyak yang bekerja di perusahaan ternama.
              </p>
              <div class="text-center">
                <a href="/about" class="more-btn"><span>Lainnya</span> <i class="bi bi-chevron-right"></i></a>
              </div>
            </div>
          </div><!-- End Why Box -->

          <div class="col-lg-8 d-flex align-items-stretch">
            <div class="d-flex flex-column justify-content-center">
              <div class="row gy-4">
                <div class="col-xl-4" data-aos="zoom-out" data-aos-delay="300">
                  <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                    <i class="bi bi-clipboard-data"></i>
                    <h4>Program Keahlian</h4>
                    <p>5 program keahlian yang sesuai dengan kebutuhan industri</p>
                  </div>
                </div>
                <div class="col-xl-4" data-aos="zoom-out" data-aos-delay="400">
                  <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                    <i class="bi bi-gem"></i>
                    <h4>Fasilitas Modern</h4>
                    <p>Laboratorium dan workshop dengan peralatan terkini</p>
                  </div>
                </div>
                <div class="col-xl-4" data-aos="zoom-out" data-aos-delay="500">
                  <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                    <i class="bi bi-inboxes"></i>
                    <h4>Kerjasama Industri</h4>
                    <p>Program magang dan sertifikasi dari berbagai perusahaan</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div><!-- End Content-->

      </div>

    </section><!-- /Hero Section -->

<!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        
        <div class="text-center mb-4">
          <h3>Siswa yang Telah Daftar</h3>
        </div>

        <div class="row gy-4 justify-content-center">

          <div class="col-lg-2 col-md-4 col-6 d-flex flex-column align-items-center">
            <i class="fa-solid fa-laptop-code"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="45" data-purecounter-duration="1" class="purecounter"></span>
              <p>PPLG</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-4 col-6 d-flex flex-column align-items-center">
            <i class="fa-solid fa-calculator"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="38" data-purecounter-duration="1" class="purecounter"></span>
              <p>Akuntansi</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-4 col-6 d-flex flex-column align-items-center">
            <i class="fa-solid fa-palette"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="32" data-purecounter-duration="1" class="purecounter"></span>
              <p>DKV</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-4 col-6 d-flex flex-column align-items-center">
            <i class="fa-solid fa-video"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="28" data-purecounter-duration="1" class="purecounter"></span>
              <p>Animasi</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-2 col-md-4 col-6 d-flex flex-column align-items-center">
            <i class="fa-solid fa-chart-line"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="35" data-purecounter-duration="1" class="purecounter"></span>
              <p>Bisnis Digital</p>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>

    </section><!-- /Stats Section -->

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Gallery</h2>
        <p>Sekolah Pusat Keunggulan</p>
      </div><!-- End Section Title -->

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-0">

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal2.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal2.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal3.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal3.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal4.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal4.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal5.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal5.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal6.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal6.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal7.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal7.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal8.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal8.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

           <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal9.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal9.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

           <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal10.png') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal10.png') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

           <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{ asset('assets/img/gallery/gal1.jpeg') }}" class="glightbox" data-gallery="images-gallery">
                <img src="{{ asset('assets/img/gallery/gal1.jpeg') }}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

        </div>

      </div>

    </section><!-- /Gallery Section -->

@endsection