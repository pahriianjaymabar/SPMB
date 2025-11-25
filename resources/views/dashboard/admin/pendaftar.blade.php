@extends('layouts.admin')

@section('title', 'Data Pendaftar - Dashboard Admin')
@section('page-title', 'Data Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Calon Siswa</h6>
                <span class="badge bg-primary">Total: {{ $registrations->count() }} pendaftar</span>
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
                                <th>Jurusan Pilihan</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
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
                                    @if($registration->status == 'draft')
                                        <span class="badge bg-secondary">Draft</span>
                                    @elseif($registration->status == 'submitted')
                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                    @elseif($registration->status == 'verified')
                                        <span class="badge bg-info">Terverifikasi</span>
                                    @elseif($registration->status == 'accepted')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif($registration->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.pendaftar.show', $registration->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.pendaftar.edit', $registration->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($registration->status == 'submitted')
                                    <form action="{{ route('admin.pendaftar.verify', $registration->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" title="Verifikasi" onclick="return confirm('Verifikasi pendaftar ini?')">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <form action="{{ route('admin.pendaftar.destroy', $registration->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus pendaftar ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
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
                    <h5 class="mt-3 text-muted">Belum ada pendaftar</h5>
                    <p class="text-muted">Data pendaftar akan muncul di sini setelah ada yang mendaftar.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection