@extends('layouts.main')

@section('title', 'Dashboard Admin - PPDB Online')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Dashboard Admin Panitia</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h3>{{ $stats['total_registrations'] ?? 0 }}</h3>
                                    <p>Total Pendaftar</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h3>{{ $stats['pending_verification'] ?? 0 }}</h3>
                                    <p>Menunggu Verifikasi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h3>{{ $stats['verified'] ?? 0 }}</h3>
                                    <p>Terverifikasi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h3>{{ $stats['accepted'] ?? 0 }}</h3>
                                    <p>Diterima</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <h5>Menu Admin</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <a href="{{ route('admin.registrations') }}" class="btn btn-outline-primary btn-lg w-100">
                                        <i class="bi bi-people"></i><br>
                                        Kelola Pendaftar
                                    </a>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <a href="{{ route('reports.index') }}" class="btn btn-outline-success btn-lg w-100">
                                        <i class="bi bi-file-earmark-text"></i><br>
                                        Laporan
                                    </a>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <form method="POST" action="{{ route('logout') }}" class="w-100">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-lg w-100">
                                            <i class="bi bi-box-arrow-right"></i><br>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection