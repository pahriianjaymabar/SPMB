@extends('layouts.main')

@section('title', 'Edit Pendaftaran - PPDB Online')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/bn.jpg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2>EDIT DATA PENDAFTARAN</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

<section class="section" style="padding: 50px 0; background: #f8f9fa;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          

          
          @if(session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
          @endif

          <form action="{{ route('pendaftar.update', $pendaftar->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row gy-4">
              <!-- Nama Lengkap -->
              <div class="col-md-12">
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $pendaftar->nama) }}" required>
                @error('nama')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Jenis Kelamin -->
              <div class="col-md-6">
                <label for="jk" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jk" id="jk" class="form-select" required>
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L" {{ old('jk', $pendaftar->jk) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="P" {{ old('jk', $pendaftar->jk) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jk')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Tempat Lahir -->
              <div class="col-md-6">
                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $pendaftar->tempat_lahir) }}" required>
                @error('tempat_lahir')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Tanggal Lahir -->
              <div class="col-md-6">
                <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" value="{{ old('tgl_lahir', $pendaftar->tgl_lahir) }}" required>
                @error('tgl_lahir')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Wilayah -->
              <div class="col-md-6">
                <label for="wilayah_id" class="form-label">Wilayah <span class="text-danger">*</span></label>
                <select name="wilayah_id" id="wilayah_id" class="form-select" required>
                  <option value="">Pilih Wilayah</option>
                  @foreach($wilayah as $w)
                    <option value="{{ $w->id }}" {{ old('wilayah_id', $pendaftar->wilayah_id) == $w->id ? 'selected' : '' }}>{{ $w->nama }}</option>
                  @endforeach
                </select>
                @error('wilayah_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Alamat -->
              <div class="col-md-12">
                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3" required>{{ old('alamat', $pendaftar->alamat) }}</textarea>
                @error('alamat')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Gelombang -->
              <div class="col-md-6">
                <label for="gelombang_id" class="form-label">Gelombang Pendaftaran <span class="text-danger">*</span></label>
                <select name="gelombang_id" id="gelombang_id" class="form-select" required>
                  <option value="">Pilih Gelombang</option>
                  @foreach($gelombang as $g)
                    <option value="{{ $g->id }}" {{ old('gelombang_id', $pendaftar->gelombang_id) == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                  @endforeach
                </select>
                @error('gelombang_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Jurusan -->
              <div class="col-md-6">
                <label for="jurusan_id" class="form-label">Jurusan <span class="text-danger">*</span></label>
                <select name="jurusan_id" id="jurusan_id" class="form-select" required>
                  <option value="">Pilih Jurusan</option>
                  @foreach($jurusan as $j)
                    <option value="{{ $j->id }}" {{ old('jurusan_id', $pendaftar->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
                  @endforeach
                </select>
                @error('jurusan_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <!-- Submit Button -->
              <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-primary" style="background: #2c5aa0; border: none; padding: 12px 30px;">
                  <i class="bi bi-check-circle me-2"></i>Update Data
                </button>
                <a href="{{ route('pendaftar.show', $pendaftar->id) }}" class="btn btn-secondary ms-2" style="padding: 12px 30px;">
                  <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection