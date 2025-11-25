@extends('layouts.main')

@section('title', 'Detail Pendaftaran - PPDB Online')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/bn.jpg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2>DETAIL PENDAFTARAN</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

<section class="section" style="padding: 50px 0; background: #f8f9fa;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          
          <div class="text-center mb-4">
            <div class="badge bg-{{ $pendaftar->status == 'SUBMIT' ? 'warning' : ($pendaftar->status == 'ADM_PASS' ? 'success' : ($pendaftar->status == 'PAID' ? 'primary' : 'danger')) }} fs-6 mb-3">
              {{ $pendaftar->status }}
            </div>
          </div>
          
          @if(session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
          @endif

          <!-- Data Pribadi -->
          <div class="card mb-4">
            <div class="card-header" style="background: #2c5aa0; color: white;">
              <h5 class="mb-0"><i class="bi bi-person me-2"></i>Data Pribadi</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <strong>Nama Lengkap:</strong><br>
                  {{ $pendaftar->nama }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Jenis Kelamin:</strong><br>
                  {{ $pendaftar->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Tempat Lahir:</strong><br>
                  {{ $pendaftar->tempat_lahir }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Tanggal Lahir:</strong><br>
                  {{ \Carbon\Carbon::parse($pendaftar->tgl_lahir)->format('d F Y') }}
                </div>
                <div class="col-md-12 mb-3">
                  <strong>Alamat:</strong><br>
                  {{ $pendaftar->alamat }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Wilayah:</strong><br>
                  {{ $pendaftar->wilayah ?? '-' }}
                </div>
              </div>
            </div>
          </div>

          <!-- Data Pendaftaran -->
          <div class="card mb-4">
            <div class="card-header" style="background: #2c5aa0; color: white;">
              <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Data Pendaftaran</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <strong>Gelombang:</strong><br>
                  {{ $pendaftar->gelombang_id == 1 ? 'Gelombang 1 (Januari - Maret 2026)' : 'Gelombang 2 (April - Juni 2026)' }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Jurusan:</strong><br>
                  @php
                    $jurusan = [
                      1 => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                      2 => 'Akuntansi dan Keuangan Lembaga (AKL)',
                      3 => 'Desain Komunikasi Visual (DKV)',
                      4 => 'Animasi (ANM)',
                      5 => 'Bisnis Daring dan Pemasaran (BDP)'
                    ];
                  @endphp
                  {{ $jurusan[$pendaftar->jurusan_id] ?? '-' }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Tanggal Daftar:</strong><br>
                  {{ $pendaftar->created_at->format('d F Y H:i') }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Status:</strong><br>
                  <span class="badge bg-{{ $pendaftar->status == 'SUBMIT' ? 'warning' : ($pendaftar->status == 'ADM_PASS' ? 'success' : ($pendaftar->status == 'PAID' ? 'primary' : 'danger')) }}">
                    {{ $pendaftar->status }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Data Orang Tua (jika ada) -->
          @if($pendaftar->dataOrtu)
          <div class="card mb-4">
            <div class="card-header" style="background: #2c5aa0; color: white;">
              <h5 class="mb-0"><i class="bi bi-people me-2"></i>Data Orang Tua</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <strong>Nama Ayah:</strong><br>
                  {{ $pendaftar->dataOrtu->nama_ayah ?? '-' }}
                </div>
                <div class="col-md-6 mb-3">
                  <strong>Nama Ibu:</strong><br>
                  {{ $pendaftar->dataOrtu->nama_ibu ?? '-' }}
                </div>
              </div>
            </div>
          </div>
          @endif

          <!-- Berkas (jika ada) -->
          @if($pendaftar->berkas->count() > 0)
          <div class="card mb-4">
            <div class="card-header" style="background: #2c5aa0; color: white;">
              <h5 class="mb-0"><i class="bi bi-file-earmark me-2"></i>Berkas</h5>
            </div>
            <div class="card-body">
              @foreach($pendaftar->berkas as $berkas)
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span>{{ $berkas->nama_berkas }}</span>
                <a href="{{ $berkas->file_path }}" class="btn btn-sm btn-outline-primary" target="_blank">
                  <i class="bi bi-download"></i> Download
                </a>
              </div>
              @endforeach
            </div>
          </div>
          @endif

          <!-- Action Buttons -->
          <div class="text-center">
            <a href="{{ route('pendaftar.edit', $pendaftar->id) }}" class="btn btn-warning">
              <i class="bi bi-pencil me-2"></i>Edit Data
            </a>
            <a href="{{ route('pendaftar.index') }}" class="btn btn-secondary ms-2">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection