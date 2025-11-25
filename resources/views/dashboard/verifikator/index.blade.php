@extends('layouts.verifikator')

@section('title', 'Dashboard Verifikator')
@section('page-title', 'Dashboard Verifikator')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="alert alert-info" role="alert">
            <i class="bi bi-info-circle"></i> Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Anda bertugas memverifikasi berkas dan data pendaftar.
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Berkas Menunggu Verifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingDocuments }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-file-earmark-text fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pendaftar Menunggu Verifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingRegistrations }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-person-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Siswa Terverifikasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $verifiedStudents }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Menu Verifikator</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('verifikator.documents') }}" class="text-decoration-none">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5><i class="bi bi-file-earmark-check"></i> Verifikasi Berkas</h5>
                                    <p>Periksa dan verifikasi berkas yang diupload pendaftar</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('verifikator.registrations') }}" class="text-decoration-none">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5><i class="bi bi-person-check"></i> Verifikasi Pendaftar</h5>
                                    <p>Verifikasi data dan status pendaftar</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection