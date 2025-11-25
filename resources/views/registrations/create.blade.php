@extends('layouts.main')

@section('title', 'Pendaftaran - PPDB Online')

@push('styles')
<style>
.registration-section {
    background: url('{{ asset('assets/img/lap.jpeg') }}') center/cover;
    min-height: 100vh;
    position: relative;
}

.registration-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.9);
    z-index: 1;
}

.registration-card {
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 2;
}

.step-nav {
    border-bottom: 1px solid #e0e0e0;
    margin-bottom: 2rem;
}

.step-nav .nav-link {
    color: #6c757d;
    border: none;
    border-bottom: 2px solid transparent;
    border-radius: 0;
}

.step-nav .nav-link.active {
    color: #2c5aa0;
    border-bottom-color: #2c5aa0;
    background: none;
}

.form-control {
    border: 1px solid #d0d7de;
    border-radius: 6px;
    padding: 8px 12px;
}

.form-control:focus {
    border-color: #2c5aa0;
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

.btn-primary {
    background-color: #2c5aa0;
    border-color: #2c5aa0;
    border-radius: 6px;
    padding: 10px 20px;
}

.btn-primary:hover {
    background-color: #1e3d6f;
    border-color: #1e3d6f;
}

.progress-bar {
    background-color: #2c5aa0;
}

.birth-date-dropdowns .form-control {
    font-size: 0.9rem;
    padding: 6px 8px;
}

.birth-date-dropdowns .col-4:first-child .form-control {
    text-align: center;
}

.birth-date-dropdowns .small {
    font-size: 0.75rem;
    margin-bottom: 0.25rem;
}

@media (max-width: 576px) {
    .birth-date-dropdowns .row {
        gap: 0.25rem;
    }
    .birth-date-dropdowns .form-control {
        font-size: 0.8rem;
        padding: 4px 6px;
    }
}
</style>
@endpush

@section('content')
<section class="registration-section d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="registration-card">
          <div class="card-body p-4">
            
            <!-- Header -->
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/logo.JPG') }}" alt="Logo" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 15px;">
              <h3 style="color: #2c5aa0; font-weight: 600;">SMK BAKTI NUSANTARA 666</h3>
              <p class="text-muted mb-0">Formulir Pendaftaran PPDB Online</p>
            </div>

            <!-- Progress -->
            <div class="mb-4">
              <div class="progress" style="height: 4px;">
                <div class="progress-bar" role="progressbar" style="width: 33%"></div>
              </div>
              <div class="d-flex justify-content-between mt-2">
                <small class="text-primary fw-bold">1. Data Diri</small>
                <small class="text-muted">2. Berkas</small>
                <small class="text-muted">3. Pembayaran</small>
              </div>
            </div>

            <!-- Registration Form -->
            <form method="POST" action="{{ route('registrations.store') }}">
              @csrf
              
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="full_name" class="form-label">Nama Lengkap *</label>
                  <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                         id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                  @error('full_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email *</label>
                  <div class="input-group">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email') }}" required>
                    <button type="button" class="btn btn-outline-primary" id="sendOtpBtn">
                      Kirim OTP
                    </button>
                  </div>
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <div id="emailStatus" class="mt-1"></div>
                </div>
                
                <div class="col-md-6 mb-3" id="otpField" style="display: none;">
                  <label for="otp" class="form-label">Kode OTP *</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="otp" maxlength="6" placeholder="Masukkan 6 digit OTP">
                    <button type="button" class="btn btn-outline-success" id="verifyOtpBtn">
                      Verifikasi
                    </button>
                  </div>
                  <div id="otpStatus" class="mt-1"></div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="phone" class="form-label">No. Telepon *</label>
                  <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                         id="phone" name="phone" value="{{ old('phone') }}" required>
                  @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6 mb-3">
                  <label for="gender" class="form-label">Jenis Kelamin *</label>
                  <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                  </select>
                  @error('gender')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="birth_place" class="form-label">Tempat Lahir *</label>
                  <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                         id="birth_place" name="birth_place" value="{{ old('birth_place') }}" required>
                  @error('birth_place')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6 mb-3">
                  <label for="birth_date" class="form-label">Tanggal Lahir *</label>
                  <div class="row g-2 birth-date-dropdowns">
                    <div class="col-4">
                      <label class="form-label small text-muted mb-1">Tanggal</label>
                      <select class="form-control @error('birth_date') is-invalid @enderror" id="birth_day" name="birth_day" required>
                        <option value="">--</option>
                        @for($i = 1; $i <= 31; $i++)
                          <option value="{{ sprintf('%02d', $i) }}" {{ old('birth_day') == sprintf('%02d', $i) ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                      </select>
                    </div>
                    <div class="col-4">
                      <label class="form-label small text-muted mb-1">Bulan</label>
                      <select class="form-control @error('birth_date') is-invalid @enderror" id="birth_month" name="birth_month" required>
                        <option value="">--</option>
                        <option value="01" {{ old('birth_month') == '01' ? 'selected' : '' }}>Januari</option>
                        <option value="02" {{ old('birth_month') == '02' ? 'selected' : '' }}>Februari</option>
                        <option value="03" {{ old('birth_month') == '03' ? 'selected' : '' }}>Maret</option>
                        <option value="04" {{ old('birth_month') == '04' ? 'selected' : '' }}>April</option>
                        <option value="05" {{ old('birth_month') == '05' ? 'selected' : '' }}>Mei</option>
                        <option value="06" {{ old('birth_month') == '06' ? 'selected' : '' }}>Juni</option>
                        <option value="07" {{ old('birth_month') == '07' ? 'selected' : '' }}>Juli</option>
                        <option value="08" {{ old('birth_month') == '08' ? 'selected' : '' }}>Agustus</option>
                        <option value="09" {{ old('birth_month') == '09' ? 'selected' : '' }}>September</option>
                        <option value="10" {{ old('birth_month') == '10' ? 'selected' : '' }}>Oktober</option>
                        <option value="11" {{ old('birth_month') == '11' ? 'selected' : '' }}>November</option>
                        <option value="12" {{ old('birth_month') == '12' ? 'selected' : '' }}>Desember</option>
                      </select>
                    </div>
                    <div class="col-4">
                      <label class="form-label small text-muted mb-1">Tahun</label>
                      <select class="form-control @error('birth_date') is-invalid @enderror" id="birth_year" name="birth_year" required>
                        <option value="">--</option>
                        @for($i = date('Y') - 15; $i >= date('Y') - 18; $i--)
                          <option value="{{ $i }}" {{ old('birth_year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                      </select>
                    </div>
                  </div>
                  <input type="hidden" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                  @error('birth_date')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="mb-3">
                <label for="address" class="form-label">Alamat Lengkap *</label>
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                @error('address')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="school_origin" class="form-label">Asal Sekolah *</label>
                  <input type="text" class="form-control @error('school_origin') is-invalid @enderror" 
                         id="school_origin" name="school_origin" value="{{ old('school_origin') }}" required>
                  @error('school_origin')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6 mb-3">
                  <label for="major_choice" class="form-label">Jurusan Pilihan *</label>
                  <select class="form-control @error('major_choice') is-invalid @enderror" id="major_choice" name="major_choice" required>
                    <option value="">Pilih Jurusan</option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ old('major_choice') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                    <option value="Akuntansi" {{ old('major_choice') == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                    <option value="Desain Komunikasi Visual" {{ old('major_choice') == 'Desain Komunikasi Visual' ? 'selected' : '' }}>Desain Komunikasi Visual</option>
                    <option value="Animasi" {{ old('major_choice') == 'Animasi' ? 'selected' : '' }}>Animasi</option>
                    <option value="Bisnis Daring dan Pemasaran" {{ old('major_choice') == 'Bisnis Daring dan Pemasaran' ? 'selected' : '' }}>Bisnis Daring dan Pemasaran</option>
                  </select>
                  @error('major_choice')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                  Daftar & Lanjutkan <i class="bi bi-arrow-right ms-2"></i>
                </button>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let emailVerified = false;

// Enable email editing
document.getElementById('email').addEventListener('input', function() {
    this.readOnly = false;
    emailVerified = false;
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('otpField').style.display = 'none';
    document.getElementById('emailStatus').innerHTML = '';
    document.getElementById('otpStatus').innerHTML = '';
});

// Send OTP
document.getElementById('sendOtpBtn').addEventListener('click', function() {
    const email = document.getElementById('email').value;
    const btn = this;
    
    if (!email) {
        alert('Masukkan email terlebih dahulu!');
        return;
    }
    
    btn.disabled = true;
    btn.textContent = 'Mengirim...';
    
    fetch('{{ route('otp.send') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('emailStatus').innerHTML = 
                '<small class="text-success"><i class="bi bi-check-circle"></i> ' + data.message + '</small>';
            document.getElementById('otpField').style.display = 'block';
            document.getElementById('email').readOnly = true;
            

        } else {
            document.getElementById('emailStatus').innerHTML = 
                '<small class="text-danger"><i class="bi bi-x-circle"></i> ' + data.message + '</small>';
        }
    })
    .catch(error => {
        document.getElementById('emailStatus').innerHTML = 
            '<small class="text-danger">Terjadi kesalahan. Coba lagi.</small>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Kirim OTP';
    });
});

// Verify OTP
document.getElementById('verifyOtpBtn').addEventListener('click', function() {
    const email = document.getElementById('email').value;
    const otp = document.getElementById('otp').value;
    const btn = this;
    
    if (!otp || otp.length !== 6) {
        alert('Masukkan kode OTP 6 digit!');
        return;
    }
    
    btn.disabled = true;
    btn.textContent = 'Verifikasi...';
    
    fetch('{{ route('otp.verify') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: email, otp: otp })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('otpStatus').innerHTML = 
                '<small class="text-success"><i class="bi bi-check-circle"></i> ' + data.message + '</small>';
            emailVerified = true;
            document.getElementById('submitBtn').disabled = false;
            document.getElementById('otp').readOnly = true;
            btn.style.display = 'none';
        } else {
            document.getElementById('otpStatus').innerHTML = 
                '<small class="text-danger"><i class="bi bi-x-circle"></i> ' + data.message + '</small>';
        }
    })
    .catch(error => {
        document.getElementById('otpStatus').innerHTML = 
            '<small class="text-danger">Terjadi kesalahan. Coba lagi.</small>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Verifikasi';
    });
});

// File size validation function
function validateFileSize(input) {
    const maxSize = 1 * 1024 * 1024; // 1MB in bytes
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (files[i].size > maxSize) {
            alert(`Berkas ${files[i].name} terlalu besar. Maksimal 1MB per berkas.\n\nTips: Kompres gambar atau gunakan format PDF untuk mengurangi ukuran file.`);
            input.value = ''; // Clear the input
            return false;
        }
    }
    return true;
}

// Combine birth date dropdowns
function updateBirthDate() {
    const day = document.getElementById('birth_day').value;
    const month = document.getElementById('birth_month').value;
    const year = document.getElementById('birth_year').value;
    
    if (day && month && year) {
        // Validate date
        const date = new Date(year, month - 1, day);
        if (date.getFullYear() == year && date.getMonth() == month - 1 && date.getDate() == day) {
            const birthDate = year + '-' + month + '-' + day;
            document.getElementById('birth_date').value = birthDate;
        } else {
            // Invalid date
            document.getElementById('birth_date').value = '';
            alert('Tanggal tidak valid! Silakan pilih tanggal yang benar.');
        }
    } else {
        document.getElementById('birth_date').value = '';
    }
}

// Update days based on selected month and year
function updateDaysInMonth() {
    const month = document.getElementById('birth_month').value;
    const year = document.getElementById('birth_year').value;
    const daySelect = document.getElementById('birth_day');
    const currentDay = daySelect.value;
    
    if (month && year) {
        const daysInMonth = new Date(year, month, 0).getDate();
        
        // Clear existing options except the first one
        daySelect.innerHTML = '<option value="">--</option>';
        
        // Add days based on the month
        for (let i = 1; i <= daysInMonth; i++) {
            const option = document.createElement('option');
            const dayValue = String(i).padStart(2, '0');
            option.value = dayValue;
            option.textContent = i;
            if (currentDay === dayValue && i <= daysInMonth) {
                option.selected = true;
            }
            daySelect.appendChild(option);
        }
    }
}

// Add event listeners to birth date dropdowns
document.getElementById('birth_day').addEventListener('change', updateBirthDate);
document.getElementById('birth_month').addEventListener('change', function() {
    updateDaysInMonth();
    updateBirthDate();
});
document.getElementById('birth_year').addEventListener('change', function() {
    updateDaysInMonth();
    updateBirthDate();
});

// Initialize birth date on page load if old values exist
document.addEventListener('DOMContentLoaded', function() {
    const oldBirthDate = '{{ old('birth_date') }}';
    if (oldBirthDate) {
        const dateParts = oldBirthDate.split('-');
        if (dateParts.length === 3) {
            document.getElementById('birth_year').value = dateParts[0];
            document.getElementById('birth_month').value = dateParts[1];
            updateDaysInMonth();
            document.getElementById('birth_day').value = dateParts[2];
            updateBirthDate();
        }
    } else {
        updateDaysInMonth();
    }
});

// Prevent form submission if email not verified
document.querySelector('form').addEventListener('submit', function(e) {
    if (!emailVerified) {
        e.preventDefault();
        alert('Silakan verifikasi email terlebih dahulu!');
    }
});
</script>
@endpush