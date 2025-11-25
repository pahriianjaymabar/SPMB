@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-house me-2"></i>Dashboard Siswa
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle me-2"></i>Selamat Datang!</h5>
                        <p class="mb-0">Anda belum memiliki data pendaftaran. Silakan lakukan pendaftaran terlebih dahulu.</p>
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('registrations.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>Mulai Pendaftaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection