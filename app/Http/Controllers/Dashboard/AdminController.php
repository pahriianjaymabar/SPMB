<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\Jurusan;

class AdminController extends Controller
{
    public function index()
    {
        $totalPendaftar = Pendaftar::count();
        $diterima = Pendaftar::where('status', 'ADM_PASS')->count();
        $menungguVerifikasi = Pendaftar::where('status', 'SUBMIT')->count();
        $jurusanTersedia = Jurusan::count();
        
        return view('dashboard.admin.index', compact(
            'totalPendaftar', 'diterima', 'menungguVerifikasi', 'jurusanTersedia'
        ));
    }
    
    public function pendaftar()
    {
        $pendaftar = Pendaftar::with(['jurusan', 'gelombang'])->latest()->get();
        return view('dashboard.admin.pendaftar', compact('pendaftar'));
    }
}