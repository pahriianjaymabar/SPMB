@extends('layouts.main')

@section('title', 'Contact - PPDB Online')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/lap.jpeg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2 style="color: white;">HUBUNGI KAMI</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

<section class="section" style="padding: 50px 0; background: #f8f9fa;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          

          
          @if(session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
          @endif

          <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-4 mb-4">
              <div class="info-item d-flex mb-4">
                <i class="bi bi-geo-alt flex-shrink-0" style="font-size: 24px; color: #2c5aa0; margin-right: 15px;"></i>
                <div>
                  <h4>Alamat</h4>
                  <p>JL. PERCOBAAN KM. 17 NO. 65 CILEUNYI<br>Cimekar, Kec. Cileunyi, Kab. Bandung<br>Prov. Jawa Barat</p>
                </div>
              </div>

              <div class="info-item d-flex mb-4">
                <i class="bi bi-telephone flex-shrink-0" style="font-size: 24px; color: #2c5aa0; margin-right: 15px;"></i>
                <div>
                  <h4>Telepon</h4>
                  <p>+62 831 7456 8325</p>
                </div>
              </div>

              <div class="info-item d-flex mb-4">
                <i class="bi bi-envelope flex-shrink-0" style="font-size: 24px; color: #2c5aa0; margin-right: 15px;"></i>
                <div>
                  <h4>Email</h4>
                  <p>ppdb@baknus.sch.id</p>
                </div>
              </div>

              <div class="info-item d-flex">
                <i class="bi bi-clock flex-shrink-0" style="font-size: 24px; color: #2c5aa0; margin-right: 15px;"></i>
                <div>
                  <h4>Jam Operasional</h4>
                  <p>Senin - Jumat: 08:00 - 16:00<br>Sabtu: 08:00 - 12:00</p>
                </div>
              </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
              <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="row gy-4">
                  <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required value="{{ old('name') }}">
                    @error('name')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <input type="email" class="form-control" name="email" placeholder="Email" required value="{{ old('email') }}">
                    @error('email')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-12">
                    <input type="text" class="form-control" name="subject" placeholder="Subject" required value="{{ old('subject') }}">
                    @error('subject')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-12">
                    <textarea class="form-control" name="message" rows="6" placeholder="Pesan" required>{{ old('message') }}</textarea>
                    @error('message')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-primary" style="background: #2c5aa0; border: none; padding: 12px 30px;">Kirim Pesan</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Map -->
          <div class="row mt-5">
            <div class="col-12">
              <h4 class="mb-3">Lokasi Sekolah</h4>
              <div style="height: 300px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <p class="text-muted">Google Maps akan ditampilkan di sini</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection