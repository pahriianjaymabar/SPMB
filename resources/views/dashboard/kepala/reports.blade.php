@extends('layouts.kepala')

@section('title', 'Laporan PPDB')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Laporan PPDB</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('kepala.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-sm-5">
                            <h4 class="header-title">Laporan Pendaftaran Siswa</h4>
                            <p class="text-muted font-13 mb-4">
                                Laporan lengkap data pendaftaran siswa baru SMK Bakti Nusantara 666
                            </p>
                        </div>
                        <div class="col-sm-7">
                            <div class="text-sm-end">
                                <a href="{{ route('reports.pdf') }}" class="btn btn-danger mb-2 me-1">
                                    <i class="mdi mdi-file-pdf me-1"></i> Export PDF
                                </a>
                                
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-centered table-striped dt-responsive nowrap w-100" id="products-datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>NISN</th>
                                    <th>Jurusan Pilihan</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrations as $index => $registration)
                                <tr>
                                    <td>{{ $registrations->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="avatar-sm">
                                                    <span class="avatar-title bg-primary-lighten text-primary rounded-circle">
                                                        {{ strtoupper(substr($registration->full_name, 0, 2)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h5 class="my-0">{{ $registration->full_name }}</h5>
                                                <p class="mb-0 text-muted">{{ $registration->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $registration->nisn }}</td>
                                    <td>
                                        <span class="badge bg-info-lighten text-info">
                                            {{ $registration->major_choice }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($registration->status == 'accepted')
                                            <span class="badge bg-success-lighten text-success">Diterima</span>
                                        @elseif($registration->status == 'verified')
                                            <span class="badge bg-warning-lighten text-warning">Terverifikasi</span>
                                        @elseif($registration->status == 'rejected')
                                            <span class="badge bg-danger-lighten text-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary-lighten text-secondary">{{ ucfirst($registration->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registration->payment)
                                            @if($registration->payment->status == 'verified')
                                                <span class="badge bg-success-lighten text-success">
                                                    <i class="mdi mdi-check-circle me-1"></i>Lunas
                                                </span>
                                            @elseif($registration->payment->status == 'pending')
                                                <span class="badge bg-warning-lighten text-warning">
                                                    <i class="mdi mdi-clock me-1"></i>Pending
                                                </span>
                                            @else
                                                <span class="badge bg-danger-lighten text-danger">
                                                    <i class="mdi mdi-close-circle me-1"></i>Ditolak
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-lighten text-secondary">
                                                <i class="mdi mdi-minus-circle me-1"></i>Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-horizontal"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a href="{{ route('admin.pendaftar.show', $registration->id) }}" class="dropdown-item">
                                                    <i class="mdi mdi-eye me-1"></i>Lihat Detail
                                                </a>
                                                <a href="javascript:void(0);" class="dropdown-item" onclick="printRegistration({{ $registration->id }})">
                                                    <i class="mdi mdi-printer me-1"></i>Cetak
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-sm-12 col-md-5">
                            <div class="dataTables_info">
                                Menampilkan {{ $registrations->firstItem() }} sampai {{ $registrations->lastItem() }} 
                                dari {{ $registrations->total() }} data
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-7">
                            <div class="dataTables_paginate paging_simple_numbers float-end">
                                {{ $registrations->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function printRegistration(id) {
    window.open('/admin/pendaftar/' + id + '/print', '_blank');
}
</script>
@endpush
@endsection