@extends('layouts.main')

@section('title', 'Dashboard Pendaftar')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2>Dashboard Pendaftar</h2>
            <p>Selamat datang, {{ auth()->user()->name }}!</p>
            
            <div class="card">
                <div class="card-body">
                    <h5>Status Pendaftaran</h5>
                    <p>Kelola data pendaftaran dan upload berkas Anda di sini.</p>
                    
                    <a href="{{ route('logout') }}" class="btn btn-danger" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection