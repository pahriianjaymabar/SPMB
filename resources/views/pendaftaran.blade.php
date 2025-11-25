@extends('layouts.main')

@section('title', 'Pendaftaran - PPDB Online')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/ppdb.jpeg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2 style="color: white;">PENDAFTARAN PESERTA DIDIK BARU</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

<!-- Pendaftaran Section -->
<section class="section" style="padding: 80px 0; background: #f8f9fa;">
  <div class="container">
    
    <!-- Info Pendaftaran -->
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h2 style="color: #2c5aa0; margin-bottom: 30px;">INFORMASI PENDAFTARAN</h2>
        <p class="lead">Bergabunglah dengan SMK Bakti Nusantara 666 dan wujudkan masa depan cemerlang Anda!</p>
      </div>
    </div>

    <!-- Persyaratan -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-header" style="background: #f4f8feff; color: white;">
            <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Persyaratan Pendaftaran</h5>
          </div>
          <div class="card-body">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Lulusan SMP/MTs sederajat</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Fotokopi Ijazah SMP/MTs yang telah dilegalisir</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Fotokopi SKHUN yang telah dilegalisir</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Fotokopi Kartu Keluarga</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Fotokopi Akta Kelahiran</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pas foto 3x4 sebanyak 4 lembar</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Surat keterangan sehat dari dokter</li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6 mb-4">
        <div class="card h-100" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-header" style="background: #f4f8feff; color: white;">
            <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Jadwal Pendaftaran</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <strong>Gelombang 1:</strong><br>
              <small class="text-muted">1 Januari - 31 Maret 2026</small>
            </div>
            <div class="mb-3">
              <strong>Gelombang 2:</strong><br>
              <small class="text-muted">1 April - 30 Juni 2026</small>
            </div>
            <div class="mb-3">
              <strong>Gelombang 3:</strong><br>
              <small class="text-muted">1 Juli - 31 Agustus 2026</small>
            </div>
            <hr>
            <div class="mb-3">
              <strong>Biaya Pendaftaran:</strong><br>
              <span class="text-success fw-bold">Rp 1.000.000,-</span>
            </div>
            <div>
              <strong>Lokasi Pendaftaran:</strong><br>
              <small>SMK Bakti Nusantara 666<br>Jl. Percobaan No. 65, Kec Cileunyi, Kabupaten Bandung</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Jurusan yang Tersedia -->
    <div class="row mb-5">
      <div class="col-12">
        <div class="card" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          <div class="card-header" style="background: #f4f8feff; color: white;">
            <h5 class="mb-0"><i class="bi bi-mortarboard me-2"></i>Jurusan yang Tersedia</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="text-center p-3" style="background: #f8f9fa; border-radius: 10px;">
                  <i class="bi bi-code-slash" style="font-size: 2rem; color: #2c5aa0;"></i>
                  <h6 class="mt-2">Pengembangan Perangkat Lunak dan Gim</h6>
                  <small class="text-muted">PPLG</small>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="text-center p-3" style="background: #f8f9fa; border-radius: 10px;">
                  <i class="bi bi-calculator" style="font-size: 2rem; color: #2c5aa0;"></i>
                  <h6 class="mt-2">Akuntansi dan Keuangan Lembaga</h6>
                  <small class="text-muted">Akuntansi</small>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="text-center p-3" style="background: #f8f9fa; border-radius: 10px;">
                  <i class="bi bi-palette" style="font-size: 2rem; color: #2c5aa0;"></i>
                  <h6 class="mt-2">Desain Komunikasi Visual</h6>
                  <small class="text-muted">DKV</small>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="text-center p-3" style="background: #f8f9fa; border-radius: 10px;">
                  <i class="bi bi-camera-video" style="font-size: 2rem; color: #2c5aa0;"></i>
                  <h6 class="mt-2">Animasi</h6>
                  <small class="text-muted">Animasi</small>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="text-center p-3" style="background: #f8f9fa; border-radius: 10px;">
                  <i class="bi bi-graph-up-arrow" style="font-size: 2rem; color: #2c5aa0;"></i>
                  <h6 class="mt-2">Bisnis Digital</h6>
                  <small class="text-muted">Bisnis Digital</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tombol Daftar -->
    <div class="row">
      <div class="col-12 text-center">
        <div class="card" style="border: none; box-shadow: 0 0 20px rgba(0,0,0,0.1); background: linear-gradient(135deg, #2c5aa0 0%, #1e3d72 100%);">
          <div class="card-body py-5">
            <h3 class="text-white mb-3">Siap untuk Bergabung?</h3>
            <p class="text-white mb-4">Daftarkan diri Anda sekarang dan mulai perjalanan menuju masa depan yang cerah!</p>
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