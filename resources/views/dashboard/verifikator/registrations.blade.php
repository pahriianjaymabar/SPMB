@extends('layouts.verifikator')

@section('title', 'Verifikasi Pendaftar - Dashboard Verifikator')
@section('page-title', 'Verifikasi Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pendaftar Menunggu Verifikasi</h6>
            </div>
            <div class="card-body">
                @if($registrations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Pendaftaran</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Jurusan</th>
                                <th>Berkas</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrations as $index => $registration)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $registration->registration_number }}</td>
                                <td>{{ $registration->full_name }}</td>
                                <td>{{ $registration->email }}</td>
                                <td>{{ $registration->major_choice }}</td>
                                <td>
                                    @php
                                        $verifiedDocs = $registration->documents->where('status', 'verified')->count();
                                        $totalDocs = $registration->documents->count();
                                    @endphp
                                    @if($totalDocs > 0)
                                        <span class="badge bg-{{ $verifiedDocs == $totalDocs ? 'success' : 'warning' }}">
                                            {{ $verifiedDocs }}/{{ $totalDocs }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">0/0</span>
                                    @endif
                                </td>
                                <td>
                                    @if($registration->payment)
                                        @if($registration->payment->status == 'verified')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($registration->payment->status == 'paid')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @else
                                            <span class="badge bg-danger">Belum Bayar</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($registration->status == 'submitted')
                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                    @elseif($registration->status == 'verified')
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @elseif($registration->status == 'accepted')
                                        <span class="badge bg-primary">Diterima</span>
                                    @elseif($registration->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($registration->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('registrations.show', $registration) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($registration->status != 'verified' && $registration->status != 'accepted')
                                    <form method="POST" action="{{ route('registrations.verify', $registration) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Verifikasi" onclick="return confirm('Verifikasi pendaftar ini?')">
                                            <i class="bi bi-check-circle"></i> Verifikasi
                                        </button>
                                    </form>
                                    @endif
                                    @if($registration->status == 'verified')
                                    <form method="POST" action="{{ route('registrations.accept', $registration) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary" title="Terima" onclick="return confirm('Terima pendaftar ini?')">
                                            <i class="bi bi-check2-all"></i> Terima
                                        </button>
                                    </form>
                                    @endif
                                    @if($registration->status != 'rejected' && $registration->status != 'accepted')
                                    <form method="POST" action="{{ route('registrations.reject', $registration) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak pendaftar ini?')">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center">
                    {{ $registrations->links() }}
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">Tidak ada pendaftar yang perlu diverifikasi</h5>
                    <p class="text-muted">Semua pendaftar sudah diverifikasi atau belum ada yang mendaftar.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection