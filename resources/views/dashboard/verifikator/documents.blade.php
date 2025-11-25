@extends('layouts.verifikator')

@section('title', 'Verifikasi Berkas - Dashboard Verifikator')
@section('page-title', 'Verifikasi Berkas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Berkas Menunggu Verifikasi</h6>
            </div>
            <div class="card-body">
                @if($documents->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pendaftar</th>
                                <th>Jenis Berkas</th>
                                <th>Tanggal Upload</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documents as $index => $document)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $document->registration->full_name }}</td>
                                <td>{{ $document->document_type }}</td>
                                <td>{{ $document->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($document->status == 'pending')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($document->status == 'verified')
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ asset('storage/' . $document->file_path) }}" class="btn btn-sm btn-info" target="_blank" title="Lihat Berkas">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($document->status == 'pending')
                                    <form method="POST" action="{{ route('documents.verify', $document) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Verifikasi" onclick="return confirm('Verifikasi berkas ini?')">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('documents.reject', $document) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak berkas ini?')">
                                            <i class="bi bi-x-circle"></i>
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
                    {{ $documents->links() }}
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">Tidak ada berkas yang perlu diverifikasi</h5>
                    <p class="text-muted">Semua berkas sudah diverifikasi atau belum ada yang diupload.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection