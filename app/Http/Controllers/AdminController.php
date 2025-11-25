<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPendaftar = Pendaftar::count();
        $pendaftarHariIni = Pendaftar::whereDate('created_at', today())->count();
        $statusCounts = Pendaftar::select('status', DB::raw('count(*) as total'))
                                ->groupBy('status')
                                ->pluck('total', 'status');
        
        return view('admin.dashboard', compact('totalPendaftar', 'pendaftarHariIni', 'statusCounts'));
    }

    public function masterData()
    {
        $jurusan = Jurusan::all();
        $gelombang = Gelombang::all();
        $wilayah = Wilayah::all();
        
        return view('admin.master-data', compact('jurusan', 'gelombang', 'wilayah'));
    }

    public function monitoringBerkas()
    {
        $pendaftar = Pendaftar::with(['berkas', 'jurusan', 'gelombang'])
                             ->whereHas('berkas')
                             ->get();
        
        return view('admin.monitoring-berkas', compact('pendaftar'));
    }

    public function petaSebaran()
    {
        $pendaftar = Pendaftar::with(['wilayah', 'jurusan'])
                             ->whereNotNull('lat')
                             ->whereNotNull('lng')
                             ->get();
        
        return view('admin.peta-sebaran', compact('pendaftar'));
    }

    public function laporanPendaftar(Request $request)
    {
        $query = Pendaftar::with(['jurusan', 'gelombang', 'wilayah']);
        
        if ($request->filled('gelombang_id')) {
            $query->where('gelombang_id', $request->gelombang_id);
        }
        
        if ($request->filled('jurusan_id')) {
            $query->where('jurusan_id', $request->jurusan_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $pendaftar = $query->get();
        
        if ($request->format === 'excel') {
            return $this->exportExcel($pendaftar);
        }
        
        return view('admin.laporan', compact('pendaftar'));
    }

    private function exportExcel($pendaftar)
    {
        // Implementation for Excel export
        return response()->json(['message' => 'Export Excel feature']);
    }
}