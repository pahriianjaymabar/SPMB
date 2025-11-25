@extends('layouts.kepala')

@section('title', 'Data Pendaftar - Dashboard Kepala Sekolah')

@section('content')
<div class="page-title-box">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0"><i class="fas fa-users me-2"></i>Data Pendaftar</h1>
            <p class="text-muted mb-0">Monitoring dan Evaluasi Calon Siswa</p>
        </div>
        <div>
            <span class="badge bg-primary fs-6">Total: {{ $registrations->total() }} Pendaftar</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Calon Siswa</h6>
            </div>
            <div class="card-body">
                @if($registrations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>No. Pendaftaran</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Jurusan Pilihan</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrations as $index => $registration)
                            <tr>
                                <td>{{ ($registrations->currentPage() - 1) * $registrations->perPage() + $index + 1 }}</td>
                                <td><strong>{{ $registration->registration_number }}</strong></td>
                                <td>{{ $registration->full_name }}</td>
                                <td>{{ $registration->email }}</td>
                                <td>{{ $registration->major_choice }}</td>
                                <td>
                                    @if($registration->status == 'draft')
                                        <span class="badge bg-secondary">Draft</span>
                                    @elseif($registration->status == 'submitted')
                                        <span class="badge bg-info">Diajukan</span>
                                    @elseif($registration->status == 'verified')
                                        <span class="badge bg-warning">Terverifikasi</span>
                                    @elseif($registration->status == 'accepted')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif($registration->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('registrations.show', $registration) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-3">
                    {{ $registrations->links() }}
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">Tidak ada data pendaftar</h5>
                    <p class="text-muted">Belum ada calon siswa yang mendaftar.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                <h5>{{ $registrations->total() }}</h5>
                <small class="text-muted">Total Pendaftar</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                <h5>{{ $registrations->where('status', 'accepted')->count() }}</h5>
                <small class="text-muted">Diterima</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h5>{{ $registrations->where('status', 'verified')->count() }}</h5>
                <small class="text-muted">Terverifikasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <i class="fas fa-file-alt fa-2x text-info mb-2"></i>
                <h5>{{ $registrations->where('status', 'submitted')->count() }}</h5>
                <small class="text-muted">Diajukan</small>
            </div>
        </div>
    </div>
</div>
@endsection