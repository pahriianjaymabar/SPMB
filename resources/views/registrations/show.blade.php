@extends('layouts.main')

@section('title', 'Status Pendaftaran - PPDB Online')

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

.step-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.step-item.completed {
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.step-item.active {
    background-color: #fff3cd;
    border-color: #ffeaa7;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 1rem;
}

.step-number.completed {
    background-color: #28a745;
    color: white;
}

.step-number.active {
    background-color: #ffc107;
    color: #212529;
}

.step-number.pending {
    background-color: #6c757d;
    color: white;
}

.btn-upload {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-upload:hover {
    background-color: #138496;
    border-color: #117a8b;
    color: white;
}

@media print {
    .registration-section::before {
        display: none;
    }
    
    .registration-card {
        background: white !important;
        box-shadow: none !important;
        border: 1px solid #000 !important;
    }
    
    .btn, .alert .btn-close {
        display: none !important;
    }
    
    .alert {
        border: 1px solid #000 !important;
        background: white !important;
        color: black !important;
    }
    
    body {
        background: white !important;
    }
    
    .registration-section {
        background: white !important;
        min-height: auto !important;
    }
}
</style>
@endpush

@section('content')
<section class="registration-section d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="registration-card">
          <div class="card-body p-4">
            
            <!-- Header -->
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/logo.JPG') }}" alt="Logo" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 15px;">
              <h3 style="color: #2c5aa0; font-weight: 600;">Bukti Pendaftaran PPDB</h3>
              <p class="text-muted mb-1">No. Pendaftaran: <strong>{{ $registration->registration_number }}</strong></p>
              <p class="text-muted mb-0">Tanggal Daftar: <strong>{{ $registration->created_at->format('d/m/Y H:i') }}</strong></p>
            </div>
            
            <!-- Info Login -->
            <div class="alert alert-info mb-4">
              <div class="row align-items-center">
                <div class="col-md-8">
                  <h6 class="mb-1"><i class="bi bi-info-circle me-2"></i>Informasi Akun Login</h6>
                  <p class="mb-1">Email: <strong>{{ $registration->email }}</strong></p>
                  <p class="mb-0">Password: <strong>password123</strong> <small class="text-muted">(Disarankan untuk diganti)</small></p>
                </div>
                <div class="col-md-4 text-md-end">
                  <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                    <i class="bi bi-key me-1"></i>Ubah Password
                  </button>
                </div>
              </div>
            </div>
            
            <!-- Success/Error Messages -->
            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif
            
            @if($errors->any())
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0 list-unstyled">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif

            <!-- Registration Steps -->
            <div class="row">
              <div class="col-md-4">
                <div class="step-item completed">
                  <div class="step-number completed">
                    <i class="bi bi-check"></i>
                  </div>
                  <div>
                    <h6 class="mb-1">Data Diri</h6>
                    <small class="text-muted">Lengkap</small>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="step-item {{ $registration->documents->count() > 0 ? 'completed' : 'active' }}">
                  <div class="step-number {{ $registration->documents->count() > 0 ? 'completed' : 'active' }}">
                    {{ $registration->documents->count() > 0 ? '' : '2' }}
                    @if($registration->documents->count() > 0)
                      <i class="bi bi-check"></i>
                    @endif
                  </div>
                  <div>
                    <h6 class="mb-1">Upload Berkas</h6>
                    <small class="text-muted">
                      {{ $registration->documents->count() > 0 ? 'Lengkap' : 'Belum Upload' }}
                    </small>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="step-item {{ $registration->payment && $registration->payment->status == 'verified' ? 'completed' : ($registration->documents->count() > 0 ? 'active' : '') }}">
                  <div class="step-number {{ $registration->payment && $registration->payment->status == 'verified' ? 'completed' : ($registration->documents->count() > 0 ? 'active' : 'pending') }}">
                    @if($registration->payment && $registration->payment->status == 'verified')
                      <i class="bi bi-check"></i>
                    @else
                      3
                    @endif
                  </div>
                  <div>
                    <h6 class="mb-1">Pembayaran</h6>
                    <small class="text-muted">
                      @if($registration->payment && $registration->payment->status == 'verified')
                        Lunas
                      @elseif($registration->payment && $registration->payment->status == 'paid')
                        Menunggu Verifikasi
                      @else
                        Belum Bayar
                      @endif
                    </small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Data Diri -->
            <div class="mt-4">
              <h5>Data Diri</h5>
              <div class="row">
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="40%">Nama Lengkap</td>
                      <td>: {{ $registration->full_name }}</td>
                    </tr>
                    <tr>
                      <td>Email</td>
                      <td>: {{ $registration->email }}</td>
                    </tr>
                    <tr>
                      <td>No. Telepon</td>
                      <td>: {{ $registration->phone }}</td>
                    </tr>
                    <tr>
                      <td>Jenis Kelamin</td>
                      <td>: {{ $registration->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                  </table>
                </div>
                <div class="col-md-6">
                  <table class="table table-borderless">
                    <tr>
                      <td width="40%">Tempat Lahir</td>
                      <td>: {{ $registration->birth_place }}</td>
                    </tr>
                    <tr>
                      <td>Tanggal Lahir</td>
                      <td>: {{ date('d/m/Y', strtotime($registration->birth_date)) }}</td>
                    </tr>
                    <tr>
                      <td>Asal Sekolah</td>
                      <td>: {{ $registration->school_origin }}</td>
                    </tr>
                    <tr>
                      <td>Jurusan Pilihan</td>
                      <td>: {{ $registration->major_choice }}</td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>

            <!-- Upload Berkas -->
            @if($registration->documents->count() == 0)
            <div class="mt-4">
              <h5>Upload Berkas</h5>
              <p class="text-muted">Silakan upload berkas-berkas berikut:</p>
              
              <form method="POST" action="{{ route('documents.store', $registration) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Ijazah/SKHUN *</label>
                    <input type="file" class="form-control" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" onchange="validateFileSize(this)" required>
                    <small class="text-muted">Format: PDF, JPG, PNG (Max: 1MB)</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Kartu Keluarga *</label>
                    <input type="file" class="form-control" name="kk" accept=".pdf,.jpg,.jpeg,.png" onchange="validateFileSize(this)" required>
                    <small class="text-muted">Format: PDF, JPG, PNG (Max: 1MB)</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Akta Kelahiran *</label>
                    <input type="file" class="form-control" name="akta" accept=".pdf,.jpg,.jpeg,.png" onchange="validateFileSize(this)" required>
                    <small class="text-muted">Format: PDF, JPG, PNG (Max: 1MB)</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Pas Foto 3x4 *</label>
                    <input type="file" class="form-control" name="foto" accept=".jpg,.jpeg,.png" onchange="validateFileSize(this)" required>
                    <small class="text-muted">Format: JPG, PNG (Max: 1MB)</small>
                  </div>
                </div>
                <button type="submit" class="btn btn-upload">
                  <i class="bi bi-cloud-upload me-2"></i>Upload Berkas
                </button>
              </form>
            </div>
            @endif

            <!-- Pembayaran -->
            @if($registration->documents->count() > 0 && (!$registration->payment || $registration->payment->status != 'verified'))
            <div class="mt-4">
              <h5>Pembayaran</h5>
              @if($registration->payment)
                <div class="alert alert-info">
                  <h6>Informasi Pembayaran</h6>
                  <p class="mb-1">Kode Pembayaran: <strong>{{ $registration->payment->payment_code }}</strong></p>
                  <p class="mb-1">Jumlah: <strong>Rp {{ number_format($registration->payment->amount, 0, ',', '.') }}</strong></p>
                  <p class="mb-0">Status: 
                    @if($registration->payment->status == 'paid')
                      <span class="badge bg-warning">Menunggu Verifikasi</span>
                    @else
                      <span class="badge bg-danger">Belum Bayar</span>
                    @endif
                  </p>
                </div>

                @if($registration->payment->status == 'pending')
                <div class="row">
                  <div class="col-md-6">
                    <div class="card border-primary">
                      <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-qr-code me-2"></i>Bayar dengan QRIS</h6>
                      </div>
                      <div class="card-body text-center">
                        <img src="{{ asset('assets/img/qris.jpeg') }}" alt="QRIS Code" class="img-fluid mb-3" style="max-width: 200px; border: 1px solid #dee2e6; border-radius: 8px;">
                        <p class="text-muted mb-3">Scan QR Code dengan aplikasi mobile banking atau e-wallet Anda</p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/120px-Gopay_logo.svg.png" alt="GoPay" style="height: 30px;">
                          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/120px-Logo_dana_blue.svg.png" alt="DANA" style="height: 30px;">
                          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/eb/Logo_ovo_purple.svg/120px-Logo_ovo_purple.svg.png" alt="OVO" style="height: 30px;">
                        </div>
                        <small class="text-muted">Atau transfer ke rekening:</small><br>
                        <strong>BCA: 1234567890</strong><br>
                        <small>a.n. SMK Bakti Nusantara 666</small>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran</h6>
                      </div>
                      <div class="card-body">
                        <form method="POST" action="{{ route('payments.upload-proof', $registration->payment) }}" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                            <label class="form-label">Pilih Metode Pembayaran</label>
                            <select class="form-control" name="payment_method" required>
                              <option value="">Pilih Metode</option>
                              <option value="qris">QRIS</option>
                              <option value="gopay">GoPay</option>
                              <option value="dana">DANA</option>
                              <option value="ovo">OVO</option>
                              <option value="shopeepay">ShopeePay</option>
                              <option value="bank_transfer">Transfer Bank</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Upload Bukti Pembayaran *</label>
                            <input type="file" class="form-control" name="proof" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small class="text-muted">Format: PDF, JPG, PNG (Max: 2MB)</small>
                          </div>
                          <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-upload me-2"></i>Upload Bukti Bayar
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                @endif
              @endif
            </div>
            @endif

            <!-- Status -->
            <div class="mt-4 text-center">
              <div class="alert alert-{{ $registration->status == 'accepted' ? 'success' : ($registration->status == 'verified' ? 'info' : 'warning') }}">
                <h6>Status Pendaftaran</h6>
                <p class="mb-0">
                  @if($registration->status == 'accepted')
                    <i class="bi bi-check-circle me-2"></i>Selamat! Anda diterima di SMK Bakti Nusantara 666
                  @elseif($registration->status == 'verified')
                    <i class="bi bi-clock me-2"></i>Pendaftaran sedang diproses
                  @else
                    <i class="bi bi-exclamation-triangle me-2"></i>Lengkapi semua tahap pendaftaran
                  @endif
                </p>
              </div>
              
              <!-- Action Buttons -->
              <div class="d-flex justify-content-center gap-2 mt-3">
                <button onclick="window.print()" class="btn btn-outline-primary">
                  <i class="bi bi-printer me-2"></i>Cetak Halaman
                </button>
                <a href="/" class="btn btn-secondary">
                  <i class="bi bi-house me-2"></i>Kembali ke Beranda
                </a>
              </div>
              
              <!-- Important Notes -->
              <div class="mt-4">
                <div class="card border-warning">
                  <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Catatan Penting</h6>
                  </div>
                  <div class="card-body">
                    <ul class="mb-0 list-unstyled">
                      <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Simpan bukti pendaftaran ini dengan baik</li>
                      <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Gunakan email dan password untuk login ke sistem</li>
                      <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Lengkapi upload berkas dan pembayaran sesuai jadwal</li>
                      <li class="mb-0"><i class="bi bi-check text-success me-2"></i>Pantau status pendaftaran secara berkala</li>
                    </ul>
                  </div>
                </div>
              </div>
              
              <!-- Contact Info -->
              <div class="mt-3">
                <div class="card border-info">
                  <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-telephone me-2"></i>Informasi Kontak</h6>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <p class="mb-1"><i class="bi bi-geo-alt me-2"></i><strong>Alamat:</strong></p>
                        <p class="mb-2">A108 fakhripay, Bandung, BDG 022</p>
                        <p class="mb-1"><i class="bi bi-telephone me-2"></i><strong>Telepon:</strong></p>
                        <p class="mb-0">+62 831 7456 8325</p>
                      </div>
                      <div class="col-md-6">
                        <p class="mb-1"><i class="bi bi-envelope me-2"></i><strong>Email:</strong></p>
                        <p class="mb-2">ppdb@baknus.sch.id</p>
                        <p class="mb-1"><i class="bi bi-instagram me-2"></i><strong>Instagram:</strong></p>
                        <p class="mb-0">@smkbaktinusantara666</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="changePasswordModalLabel">
          <i class="bi bi-key me-2"></i>Ubah Password
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('change.password') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="current_password" class="form-label">Password Lama</label>
            <input type="password" class="form-control" id="current_password" name="current_password" required>
          </div>
          <div class="mb-3">
            <label for="new_password" class="form-label">Password Baru</label>
            <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
            <small class="text-muted">Minimal 6 karakter</small>
          </div>
          <div class="mb-3">
            <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check me-2"></i>Ubah Password
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function validateFileSize(input) {
    const maxSize = 1 * 1024 * 1024; // 1MB in bytes
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (files[i].size > maxSize) {
            alert(`Berkas ${files[i].name} terlalu besar. Maksimal 1MB per berkas.\n\nTips: Kompres gambar atau gunakan format PDF untuk mengurangi ukuran file.`);
            input.value = '';
            return false;
        }
    }
    return true;
}

// Validate file type
function validateFileType(input) {
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (!allowedTypes.includes(files[i].type)) {
            alert(`Format file ${files[i].name} tidak didukung. Gunakan format JPG, PNG, atau PDF.`);
            input.value = '';
            return false;
        }
    }
    return true;
}

// Add event listeners for file inputs
document.addEventListener('DOMContentLoaded', function() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            validateFileSize(this) && validateFileType(this);
        });
    });
});
</script>
@endpush