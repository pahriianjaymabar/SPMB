@extends('layouts.main')

@section('title', 'Login - PPDB Online')

@section('content')

<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/lap.jpeg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative" style="padding: 100px 0;">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="card shadow-lg login-card" style="border: none; border-radius: 15px;">
          <div class="card-body p-5">
            
            <!-- Logo & Title -->
            <!-- Alert Messages -->
            @if($errors->any())
              <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0 list-unstyled">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif
            
            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif
            
            <div class="d-flex align-items-center justify-content-center mb-4">
              <!-- <img src="{{ asset('assets/img/logo.JPG') }}" alt="Logo" class="me-3" style="width: 50px; height: 50px; object-fit: contain;"> -->
              <div class="text-start">
                <h4 style="color: #2c5aa0; font-weight: bold; margin-bottom: 2px;">SMK BAKTI NUSANTARA 666</h4>
                <p class="text-muted mb-0" style="font-size: 14px;">Sistem PPDB Online</p>
              </div>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
              @csrf
              
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" 
                         id="email" name="email" value="{{ old('email') }}" required>
                </div>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-lock"></i></span>
                  <input type="password" class="form-control @error('password') is-invalid @enderror" 
                         id="password" name="password" required>
                </div>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="role" class="form-label">Login Sebagai</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                  <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin Panitia</option>
                    <option value="verifikator" {{ old('role') == 'verifikator' ? 'selected' : '' }}>Verifikator</option>
                    <option value="keuangan" {{ old('role') == 'keuangan' ? 'selected' : '' }}>Keuangan</option>
                    <option value="kepala_sekolah" {{ old('role') == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                    <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                  </select>
                </div>
                @error('role')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
              </div>

              <button type="submit" class="btn btn-primary w-100 py-2 mb-3" style="border-radius: 10px;">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
              </button>

            </form>

            <!-- Links -->
           
              <p class="text-muted">
                Belum punya akun? 
                <a href="{{ route('registrations.create') }}" class="text-decoration-none">Daftar sekarang</a>
              </p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('styles')
<style>
.login-card {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95);
}

.form-select:focus,
.form-control:focus {
    border-color: #2c5aa0;
    box-shadow: 0 0 0 0.2rem rgba(44, 90, 160, 0.25);
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #2c5aa0;
}

.btn-primary {
    background: linear-gradient(135deg, #2c5aa0 0%, #1e3d6f 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(44, 90, 160, 0.3);
}

.role-info {
    transition: opacity 0.3s ease;
    font-style: italic;
}

.invalid-feedback {
    font-size: 0.875rem;
}

.alert {
    border-radius: 10px;
    border: none;
}

.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const roleInfo = {
        'admin': 'Akses penuh untuk mengelola sistem PPDB',
        'verifikator': 'Verifikasi dokumen dan data pendaftar',
        'siswa': 'Akses dashboard siswa untuk melihat status pendaftaran'
    };
    
    // Create info element
    const infoElement = document.createElement('small');
    infoElement.className = 'text-muted mt-1';
    infoElement.style.display = 'block';
    roleSelect.parentNode.parentNode.appendChild(infoElement);
    
    roleSelect.addEventListener('change', function() {
        const selectedRole = this.value;
        if (selectedRole && roleInfo[selectedRole]) {
            infoElement.textContent = roleInfo[selectedRole];
            infoElement.style.opacity = '1';
        } else {
            infoElement.textContent = '';
            infoElement.style.opacity = '0';
        }
    });
    
    // Add loading state to submit button
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
        
        // Re-enable after 5 seconds as fallback
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 5000);
    });
});
</script>
@endpush