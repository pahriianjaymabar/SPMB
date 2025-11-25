@extends('layouts.main')

@section('title', 'Dokumentasi Sistem PPDB')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/lap.jpeg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2 style="color: white;">TENTANG KAMI</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4 gx-5">

          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="200">
            <img src="{{ asset('assets/img/gallery/gal.png') }}" class="img-fluid" alt="">
            <a href="https://youtu.be/mAZfnQBrFqI?si=7LBiUxLIvig-wEv2" class="glightbox pulsating-play-btn"></a>
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <h3>SMK Bakti Nusantara 666</h3>
            <p>
              SMK Bakti Nusantara 666 adalah sekolah menengah kejuruan yang berkomitmen untuk mencetak lulusan yang kompeten dan siap kerja. Kami menyediakan pendidikan berkualitas dengan fasilitas modern dan tenaga pengajar yang berpengalaman.
            </p>
            <ul>
              <li>
                <i class="fa-solid fa-graduation-cap"></i>
                <div>
                  <h5>Program Keahlian Berkualitas</h5>
                  <p>Program keahlian yang sesuai dengan kebutuhan industri dan fasilitas praktik yang lengkap dan modern</p>
                </div>
              </li>
              <li>
                <i class="fa-solid fa-users"></i>
                <div>
                  <h5>Tenaga Pengajar Berpengalaman</h5>
                  <p>Didukung oleh tenaga pengajar yang kompeten dan berpengalaman dalam bidangnya masing-masing</p>
                </div>
              </li>
              <li>
                <i class="fa-solid fa-handshake"></i>
                <div>
                  <h5>Kerjasama Industri</h5>
                  <p>Menjalin kerjasama dengan berbagai perusahaan untuk program magang dan penyaluran kerja lulusan</p>
                </div>
              </li>
            </ul>
          </div>

        </div>

      </div>

    </section>
    @endsection