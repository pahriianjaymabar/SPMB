@extends('layouts.kepala')

@section('title', 'Ringkasan Laporan - Dashboard Kepala Sekolah')

@section('content')
<div class="page-title-box">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0"><i class="fas fa-chart-line me-2"></i>Ringkasan Laporan</h1>
            <p class="text-muted mb-0">Laporan Lengkap PPDB Online</p>
        </div>
        <div>
            <span class="badge bg-primary fs-6">{{ date('d M Y') }}</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-file-earmark-text me-2"></i>Laporan PPDB
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">
                                        <i class="bi bi-file-pdf me-2"></i>Laporan PDF
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Download laporan pendaftaran dalam format PDF</p>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('reports.pdf', ['type' => 'all']) }}" class="btn btn-primary">
                                            <i class="bi bi-download me-2"></i>Semua Pendaftar
                                        </a>
                                        <a href="{{ route('reports.pdf', ['type' => 'accepted']) }}" class="btn btn-success">
                                            <i class="bi bi-download me-2"></i>Pendaftar Diterima
                                        </a>
                                        <a href="{{ route('reports.pdf', ['type' => 'verified']) }}" class="btn btn-info">
                                            <i class="bi bi-download me-2"></i>Pendaftar Terverifikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">
                                        <i class="bi bi-file-excel me-2"></i>Laporan Excel
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Download laporan pendaftaran dalam format Excel</p>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('reports.excel', ['type' => 'all']) }}" class="btn btn-primary">
                                            <i class="bi bi-download me-2"></i>Semua Pendaftar
                                        </a>
                                        <a href="{{ route('reports.excel', ['type' => 'accepted']) }}" class="btn btn-success">
                                            <i class="bi bi-download me-2"></i>Pendaftar Diterima
                                        </a>
                                        <a href="{{ route('reports.excel', ['type' => 'verified']) }}" class="btn btn-info">
                                            <i class="bi bi-download me-2"></i>Pendaftar Terverifikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0">
                                        <i class="bi bi-info-circle me-2"></i>Informasi Laporan
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <ul class="mb-0">
                                        <li><strong>Semua Pendaftar:</strong> Laporan lengkap semua calon siswa yang mendaftar</li>
                                        <li><strong>Pendaftar Diterima:</strong> Laporan calon siswa yang telah diterima</li>
                                        <li><strong>Pendaftar Terverifikasi:</strong> Laporan calon siswa yang telah diverifikasi</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection