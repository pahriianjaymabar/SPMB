@extends('layouts.admin')

@section('title', 'Edit Pendaftar - Dashboard Admin')
@section('page-title', 'Edit Data Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data Pendaftar</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pendaftar.update', $registration) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                                       id="full_name" name="full_name" value="{{ old('full_name', $registration->full_name) }}" required>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $registration->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $registration->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('gender', $registration->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender', $registration->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="birth_place" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control @error('birth_place') is-invalid @enderror" 
                                       id="birth_place" name="birth_place" value="{{ old('birth_place', $registration->birth_place) }}" required>
                                @error('birth_place')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                                <div class="row g-2 birth-date-dropdowns">
                                    <div class="col-4">
                                        <label class="form-label small text-muted mb-1">Tanggal</label>
                                        <select class="form-control @error('birth_date') is-invalid @enderror" id="birth_day" name="birth_day" required>
                                            <option value="">--</option>
                                            @for($i = 1; $i <= 31; $i++)
                                                @php
                                                    $currentDay = old('birth_day', $registration->birth_date ? date('d', strtotime($registration->birth_date)) : '');
                                                @endphp
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $currentDay == sprintf('%02d', $i) ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small text-muted mb-1">Bulan</label>
                                        <select class="form-control @error('birth_date') is-invalid @enderror" id="birth_month" name="birth_month" required>
                                            <option value="">--</option>
                                            @php
                                                $currentMonth = old('birth_month', $registration->birth_date ? date('m', strtotime($registration->birth_date)) : '');
                                                $months = [
                                                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                                                    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                                                    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                                ];
                                            @endphp
                                            @foreach($months as $value => $name)
                                                <option value="{{ $value }}" {{ $currentMonth == $value ? 'selected' : '' }}>{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small text-muted mb-1">Tahun</label>
                                        <select class="form-control @error('birth_date') is-invalid @enderror" id="birth_year" name="birth_year" required>
                                            <option value="">--</option>
                                            @php
                                                $currentYear = old('birth_year', $registration->birth_date ? date('Y', strtotime($registration->birth_date)) : '');
                                            @endphp
                                            @for($i = date('Y') - 15; $i >= date('Y') - 18; $i--)
                                                <option value="{{ $i }}" {{ $currentYear == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" id="birth_date" name="birth_date" value="{{ old('birth_date', $registration->birth_date) }}">
                                @error('birth_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="3" required>{{ old('address', $registration->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="school_origin" class="form-label">Asal Sekolah</label>
                                <input type="text" class="form-control @error('school_origin') is-invalid @enderror" 
                                       id="school_origin" name="school_origin" value="{{ old('school_origin', $registration->school_origin) }}" required>
                                @error('school_origin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="major_choice" class="form-label">Jurusan Pilihan</label>
                                <select class="form-control @error('major_choice') is-invalid @enderror" id="major_choice" name="major_choice" required>
                                    <option value="">Pilih Jurusan</option>
                                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ old('major_choice', $registration->major_choice) == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>PPLG</option>
                                    <option value="Akuntansi dan Keuangan Lembaga" {{ old('major_choice', $registration->major_choice) == 'Akuntansi dan Keuangan Lembaga' ? 'selected' : '' }}>Akuntansi</option>
                                    <option value="Desain Komunikasi Visual" {{ old('major_choice', $registration->major_choice) == 'Desain Komunikasi Visual' ? 'selected' : '' }}>DKV</option>
                                    <option value="Animasi" {{ old('major_choice', $registration->major_choice) == 'Animasi' ? 'selected' : '' }}>Animasi</option>
                                    <option value="Bisnis Digital" {{ old('major_choice', $registration->major_choice) == 'Bisnis Digital' ? 'selected' : '' }}>Bisnis Digital</option>
                                </select>
                                @error('major_choice')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pendaftar') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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

// Initialize birth date on page load
document.addEventListener('DOMContentLoaded', function() {
    updateDaysInMonth();
    updateBirthDate();
});
</script>
@endpush