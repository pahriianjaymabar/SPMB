@extends('layouts.main')

@section('title', 'Jurusan - PPDB Online')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/bnq.jpeg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2 style="color: white;">JURUSAN YANG TERSEDIA</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

<!-- Jurusan Section -->
<section class="section" style="padding: 80px 0;">
  <div class="container">
    
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h2 style="color: #2c5aa0; margin-bottom: 30px;">PROGRAM KEAHLIAN</h2>
        <p class="lead">Pilih jurusan yang sesuai dengan minat dan bakat Anda untuk masa depan yang cerah</p>
      </div>
    </div>

    <!-- Pengembangan Perangkat Lunak dan Gim -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/pplg.jpeg') }}" alt="PPLG" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px;">
              <h3 class="mt-3" style="color: #2c5aa0;">Pengembangan Perangkat Lunak dan Gim</h3>
              <span class="badge bg-primary">PPLG</span>
            </div>
            <h5>Kompetensi Keahlian:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pemrograman Web</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pemrograman Mobile</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Game Development</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Database Management</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>UI/UX Design</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Software Testing</li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <h5>Prospek Karir:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Software Developer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Game Developer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Web Developer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Mobile App Developer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Full Stack Developer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Software Engineer</li>
            </ul>
            
            <h5 class="mt-4">Fasilitas:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Lab Programming dengan PC Gaming</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Software Development Tools</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Game Engine Unity & Unreal</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Server untuk deployment</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Akuntansi -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/akt.jpeg') }}" alt="Akuntansi" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px;">
              <h3 class="mt-3" style="color: #2c5aa0;">Akuntansi</h3>
              <span class="badge bg-primary">AKT</span>
            </div>
            <h5>Kompetensi Keahlian:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pencatatan transaksi keuangan</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Penyusunan laporan keuangan</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Analisis laporan keuangan</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Perpajakan</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Aplikasi akuntansi komputer</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Manajemen keuangan</li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <h5>Prospek Karir:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Staff Akuntansi</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Kasir</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Admin Keuangan</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Tax Consultant</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Financial Analyst</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Wirausaha</li>
            </ul>
            
            <h5 class="mt-4">Fasilitas:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Lab Akuntansi dengan software terbaru</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Perpustakaan ekonomi</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Simulasi bank mini</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Kerjasama dengan perusahaan</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Desain Komunikasi Visual -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/dkv.jpeg') }}" alt="DKV" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px;">
              <h3 class="mt-3" style="color: #2c5aa0;">Desain Komunikasi Visual</h3>
              <span class="badge bg-primary">DKV</span>
            </div>
            <h5>Kompetensi Keahlian:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Desain Grafis</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Branding & Logo Design</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Layout & Typography</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Digital Illustration</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Photography</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Print & Digital Media</li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <h5>Prospek Karir:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Graphic Designer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Brand Designer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Creative Director</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Illustrator</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Art Director</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Freelance Designer</li>
            </ul>
            
            <h5 class="mt-4">Fasilitas:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Lab Desain dengan iMac & PC</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Adobe Creative Suite</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Drawing Tablet Wacom</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Studio Fotografi</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Animasi -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/anm.jpeg') }}" alt="Animasi" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px;">
              <h3 class="mt-3" style="color: #2c5aa0;">Animasi</h3>
              <span class="badge bg-primary">ANM</span>
            </div>
            <h5>Kompetensi Keahlian:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>2D Animation</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>3D Modeling & Animation</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Motion Graphics</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Character Design</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Video Editing</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Visual Effects (VFX)</li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <h5>Prospek Karir:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>2D/3D Animator</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Motion Graphics Designer</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Character Animator</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>VFX Artist</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Video Editor</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Content Creator</li>
            </ul>
            
            <h5 class="mt-4">Fasilitas:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Lab Animasi dengan workstation</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Software Maya, Blender, After Effects</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Render Farm</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Motion Capture Studio</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Bisnis dan Pemasaran -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/bdp.jpeg') }}" alt="Bisnis" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px;">
              <h3 class="mt-3" style="color: #2c5aa0;">Bisnis Daring dan Pemasaran</h3>
              <span class="badge bg-primary">BDP</span>
            </div>
            <h5>Kompetensi Keahlian:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pemasaran Online</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pengelolaan Bisnis Ritel</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Administrasi Transaksi</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Komunikasi Bisnis</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pengelolaan Informasi Produk</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Penataan Produk</li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-body p-4">
            <h5>Prospek Karir:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Digital Marketing Specialist</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Sales Executive</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Business Development</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>E-commerce Manager</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Entrepreneur</li>
              <li class="mb-2"><i class="bi bi-briefcase text-primary me-2"></i>Marketing Manager</li>
            </ul>
            
            <h5 class="mt-4">Fasilitas:</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Lab Bisnis dengan simulasi</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>E-commerce Platform</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Marketing Tools & Analytics</li>
              <li class="mb-2"><i class="bi bi-gear text-warning me-2"></i>Business Incubator</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="row">
      <div class="col-12 text-center">
        <div class="card" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1); background: linear-gradient(135deg, #2c5aa0 0%, #1e3d72 100%);">
          <div class="card-body py-5">
            <h3 class="text-white mb-3">Tertarik dengan Salah Satu Jurusan?</h3>
            <p class="text-white mb-4">Daftarkan diri Anda sekarang dan mulai perjalanan menuju karir impian!</p>
            <a href="{{ route('registrations.create') }}" class="btn btn-light btn-lg px-5 py-3" style="border-radius: 50px;">
              <i class="bi bi-person-plus me-2"></i>DAFTAR SEKARANG
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection