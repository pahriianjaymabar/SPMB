@extends('layouts.kepala')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Dashboard Eksekutif</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                        <li class="breadcrumb-item active">Kepala Sekolah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <h5 class="text-muted fw-normal mt-0 text-truncate" title="Total Pendaftar">Total Pendaftar</h5>
                            <h3 class="my-2 py-1">{{ number_format($totalRegistrations) }}</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2"><i class="mdi mdi-arrow-up-bold"></i></span>
                                Tahun Ajaran 2026/2027
                            </p>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <h5 class="text-muted fw-normal mt-0 text-truncate" title="Siswa Diterima">Siswa Diterima</h5>
                            <h3 class="my-2 py-1">{{ number_format($acceptedStudents) }}</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2"><i class="mdi mdi-arrow-up-bold"></i></span>
                                {{ $conversionRate }}% dari total pendaftar
                            </p>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <i class="fas fa-user-check fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <h5 class="text-muted fw-normal mt-0 text-truncate" title="Total Pendapatan">Total Pendapatan</h5>
                            <h3 class="my-2 py-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2"><i class="mdi mdi-arrow-up-bold"></i></span>
                                Dari biaya pendaftaran
                            </p>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <h5 class="text-muted fw-normal mt-0 text-truncate" title="Tingkat Konversi">Tingkat Konversi</h5>
                            <h3 class="my-2 py-1">{{ $conversionRate }}%</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2"><i class="mdi mdi-arrow-up-bold"></i></span>
                                Efektivitas PPDB
                            </p>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <i class="fas fa-chart-line fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Aktivitas -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('kepala.reports') }}" class="dropdown-item">Lihat Laporan Lengkap</a>
                            <a href="{{ route('reports.pdf') }}" class="dropdown-item">Export PDF</a>
                            <a href="{{ route('reports.excel') }}" class="dropdown-item">Export Excel</a>
                        </div>
                    </div>
                    <h4 class="header-title mb-3">Ringkasan PPDB 2026/2027</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="text-uppercase"><i class="mdi mdi-account-multiple text-primary"></i> Status Pendaftaran</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-centered mb-0">
                                        <tbody>
                                            <tr>
                                                <td>Total Pendaftar</td>
                                                <td class="text-end">{{ number_format($totalRegistrations) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Siswa Diterima</td>
                                                <td class="text-end text-success">{{ number_format($acceptedStudents) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Tingkat Penerimaan</td>
                                                <td class="text-end">{{ $conversionRate }}%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="text-uppercase"><i class="mdi mdi-cash text-success"></i> Ringkasan Keuangan</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-centered mb-0">
                                        <tbody>
                                            <tr>
                                                <td>Total Pendapatan</td>
                                                <td class="text-end">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Rata-rata per Siswa</td>
                                                <td class="text-end">Rp {{ $acceptedStudents > 0 ? number_format($totalRevenue / $acceptedStudents, 0, ',', '.') : '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td>Status Pembayaran</td>
                                                <td class="text-end text-success">Terverifikasi</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('kepala.reports') }}" class="btn btn-primary">
                            <i class="mdi mdi-file-chart me-1"></i> Lihat Laporan Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection