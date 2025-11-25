@extends('layouts.keuangan')

@section('title', 'Verifikasi Pembayaran - Dashboard Keuangan')
@section('page-title', 'Verifikasi Pembayaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pembayaran</h6>
            </div>
            <div class="card-body">
                @if($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pembayaran</th>
                                <th>Nama Pendaftar</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal Upload</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $index => $payment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $payment->payment_code }}</td>
                                <td>{{ $payment->registration->full_name ?? '-' }}</td>
                                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($payment->status == 'pending')
                                        <span class="badge bg-secondary">Belum Bayar</span>
                                    @elseif($payment->status == 'paid')
                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                    @elseif($payment->status == 'verified')
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @elseif($payment->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $payment->updated_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($payment->status == 'paid')
                                    <form method="POST" action="{{ route('payments.verify', $payment) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Verifikasi" onclick="return confirm('Verifikasi pembayaran ini?')">
                                            <i class="bi bi-check-circle"></i> Verifikasi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('payments.reject', $payment) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak pembayaran ini?')">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                    @endif
                                    @if($payment->proof_path)
                                    <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" class="btn btn-sm btn-info" title="Lihat Bukti">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center">
                    {{ $payments->links() }}
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">Tidak ada pembayaran</h5>
                    <p class="text-muted">Belum ada pembayaran yang perlu diverifikasi.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection