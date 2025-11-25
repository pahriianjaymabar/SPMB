<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('index');
});

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/jurusan', function () {
    return view('jurusan');
})->name('jurusan');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Halaman pendaftaran publik atau bukti pendaftaran untuk siswa
Route::get('/pendaftaran', function () {
    if (auth()->check() && auth()->user()->role === 'siswa') {
        // Jika siswa sudah login, tampilkan bukti pendaftaran
        $registration = \App\Models\Registration::where('user_id', auth()->id())->first();
        if ($registration) {
            return redirect()->route('registrations.show', $registration);
        }
    }
    return view('pendaftaran');
})->name('pendaftaran');

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Public registration route
Route::get('registrations/create', [RegistrationController::class, 'create'])->name('registrations.create');
Route::post('registrations', [RegistrationController::class, 'store'])->name('registrations.store');

// OTP routes
Route::post('otp/send', [\App\Http\Controllers\OTPController::class, 'sendOTP'])->name('otp.send');
Route::post('otp/verify', [\App\Http\Controllers\OTPController::class, 'verifyOTP'])->name('otp.verify');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Registration routes for authenticated users
    Route::middleware('role:siswa')->group(function () {
        Route::get('registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::post('change-password', [\App\Http\Controllers\Auth\ChangePasswordController::class, 'update'])->name('change.password');
        Route::get('registrations/{registration}/pdf', [RegistrationController::class, 'downloadPDF'])->name('registrations.pdf');
    });
    
    // Document and payment routes for all authenticated users
    Route::post('registrations/{registration}/documents', [DocumentController::class, 'store'])->middleware('large.uploads')->name('documents.store');
    Route::post('payments/{payment}/upload-proof', [PaymentController::class, 'uploadProof'])->middleware('large.uploads')->name('payments.upload-proof');
    
    // Admin and staff can view registrations
    Route::middleware('role:admin,admin_panitia,verifikator,keuangan,kepala_sekolah,siswa')->group(function () {
        Route::get('registrations/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');
    });
    
    // Admin routes
    Route::get('admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('dashboard/admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin');
    Route::middleware('role:admin,admin_panitia,kepala_sekolah')->group(function () {
        Route::get('admin/registrations', [RegistrationController::class, 'index'])->name('admin.registrations');
        Route::get('admin/pendaftar', [RegistrationController::class, 'adminIndex'])->name('admin.pendaftar');
        Route::get('admin/pendaftar/{registration}', [RegistrationController::class, 'show'])->name('admin.pendaftar.show');
        Route::get('admin/pendaftar/{registration}/edit', [RegistrationController::class, 'edit'])->name('admin.pendaftar.edit');
        Route::put('admin/pendaftar/{registration}', [RegistrationController::class, 'update'])->name('admin.pendaftar.update');
        Route::patch('admin/pendaftar/{registration}/verify', [RegistrationController::class, 'verify'])->name('admin.pendaftar.verify');
        Route::delete('admin/pendaftar/{registration}', [RegistrationController::class, 'destroy'])->name('admin.pendaftar.destroy');
    });
    
    // Verifikator routes
    Route::middleware(['auth', 'role:verifikator'])->group(function () {
        Route::get('verifikator/dashboard', [\App\Http\Controllers\VerifikatorController::class, 'dashboard'])->name('verifikator.dashboard');
        Route::get('verifikator/documents', [\App\Http\Controllers\VerifikatorController::class, 'documents'])->name('verifikator.documents');
        Route::get('verifikator/registrations', [\App\Http\Controllers\VerifikatorController::class, 'registrations'])->name('verifikator.registrations');
        Route::post('documents/{document}/verify', [DocumentController::class, 'verify'])->name('documents.verify');
        Route::post('documents/{document}/reject', [DocumentController::class, 'reject'])->name('documents.reject');
        Route::post('registrations/{registration}/verify', [RegistrationController::class, 'verify'])->name('registrations.verify');
        Route::post('registrations/{registration}/accept', [RegistrationController::class, 'accept'])->name('registrations.accept');
        Route::post('registrations/{registration}/reject', [RegistrationController::class, 'reject'])->name('registrations.reject');
    });
    
    // Keuangan routes
    Route::middleware(['auth', 'role:bagian_keuangan'])->group(function () {
        Route::get('keuangan/dashboard', [\App\Http\Controllers\KeuanganController::class, 'dashboard'])->name('keuangan.dashboard');
        Route::get('keuangan/payments', [\App\Http\Controllers\KeuanganController::class, 'payments'])->name('keuangan.payments');
        Route::post('payments/{payment}/verify', [\App\Http\Controllers\KeuanganController::class, 'verifyPayment'])->name('payments.verify');
        Route::post('payments/{payment}/reject', [\App\Http\Controllers\KeuanganController::class, 'rejectPayment'])->name('payments.reject');
    });
    
    // Kepala Sekolah routes
    Route::middleware(['auth', 'role:kepala_sekolah'])->group(function () {
        Route::get('kepala/dashboard', [\App\Http\Controllers\KepalaSekolahController::class, 'dashboard'])->name('kepala.dashboard');
        Route::get('kepala/reports', [\App\Http\Controllers\KepalaSekolahController::class, 'reports'])->name('kepala.reports');
        Route::get('kepala/pendaftar', [\App\Http\Controllers\KepalaSekolahController::class, 'pendaftar'])->name('kepala.pendaftar');
    });
    
    // Report routes
    Route::middleware('role:admin,admin_panitia,kepala_sekolah')->group(function () {
        Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/pdf', [\App\Http\Controllers\ReportController::class, 'downloadPDF'])->name('reports.pdf');
        Route::get('reports/excel', [\App\Http\Controllers\ReportController::class, 'downloadExcel'])->name('reports.excel');
    });
});
