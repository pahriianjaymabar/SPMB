@extends('layouts.main')

@section('title', 'Daftar Pendaftar - PPDB Online')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <img src="{{ asset('assets/img/bn.jpg') }}" alt="" data-aos="fade-in">
  <div class="container position-relative">
    <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
      <h2>DAFTAR PENDAFTAR</h2>
      <p>SMK BAKTI NUSANTARA 666</p>
    </div>
  </div>
</section>

<section class="section" style="padding: 50px 0; background: #f8f9fa;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
          
          <div class="d-flex justify-content-end align-items-center mb-4">
            <a href="{{ route('registrations.create') }}" class="btn btn-primary" style="background: #2c5aa0; border: none;">
              <i class="bi bi-plus-circle me-2"></i>Daftar Baru
            </a>
          </div>
          
          @if(session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
          @endif

          @if($pendaftar->count() > 0)
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead style="background: #2c5aa0; color: white;">
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>JK</th>
                  <th>Tempat, Tgl Lahir</th>
                  <th>Jurusan</th>
                  <th>Gelombang</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($pendaftar as $index => $p)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $p->nama }}</td>
                  <td>{{ $p->jk }}</td>
                  <td>{{ $p->tempat_lahir }}, {{ \Carbon\Carbon::parse($p->tgl_lahir)->format('d/m/Y') }}</td>
                  <td>{{ $p->jurusan->nama ?? '-' }}</td>
                  <td>{{ $p->gelombang->nama ?? '-' }}</td>
                  <td>
                    <span class="badge bg-{{ $p->status == 'SUBMIT' ? 'warning' : ($p->status == 'ADM_PASS' ? 'success' : ($p->status == 'PAID' ? 'primary' : 'danger')) }}">
                      {{ $p->status }}
                    </span>
                  </td>
                  <td>
                    <div class="btn-group" role="group">
                      <a href="{{ route('pendaftar.show', $p->id) }}" class="btn btn-sm btn-info" title="Detail">
                        <i class="bi bi-eye"></i>
                      </a>
                      <a href="{{ route('pendaftar.edit', $p->id) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('pendaftar.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3 text-muted">Belum ada data pendaftar</h4>
            <p class="text-muted">Silakan klik tombol "Daftar Baru" untuk menambah pendaftar</p>
          </div>
          @endif

        </div>
      </div>
    </div>
  </div>
</section>

@endsection