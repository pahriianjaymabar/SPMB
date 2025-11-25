<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->hasRole('admin_panitia')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('siswa')) {
            return $this->studentDashboard();
        } elseif ($user->hasRole('verifikator')) {
            return redirect()->route('verifikator.dashboard');
        } elseif ($user->hasRole('keuangan')) {
            return redirect()->route('keuangan.dashboard');
        } elseif ($user->hasRole('kepala_sekolah')) {
            return redirect()->route('kepala.dashboard');
        }
        
        // Default dashboard untuk role yang tidak dikenali
        return view('dashboard.siswa.index');
    }

    private function studentDashboard()
    {
        $registration = Registration::where('user_id', auth()->id())->first();
        if ($registration) {
            return redirect()->route('registrations.show', $registration);
        }
        return redirect()->route('pendaftaran');
    }

    public function adminDashboard()
    {
        $totalPendaftar = Registration::count();
        $diterima = Registration::where('status', 'accepted')->count();
        $menungguVerifikasi = Registration::where('status', 'submitted')->count();
        $jurusanTersedia = 5; // Sesuaikan dengan data jurusan yang ada
        
        return view('dashboard.admin.index', compact('totalPendaftar', 'diterima', 'menungguVerifikasi', 'jurusanTersedia'));
    }

    private function adminDashboardOld()
    {
        $stats = [
            'total_registrations' => Registration::count(),
            'pending_verification' => Registration::where('status', 'submitted')->count(),
            'verified' => Registration::where('status', 'verified')->count(),
            'accepted' => Registration::where('status', 'accepted')->count(),
        ];
        
        $recent_registrations = Registration::latest()->take(5)->get();
        
        return view('dashboard.admin', compact('stats', 'recent_registrations'));
    }

    private function verifikatorDashboard()
    {
        $pending_documents = Registration::whereHas('documents', function($query) {
            $query->where('status', 'pending');
        })->with('documents')->get();
        
        return view('dashboard.verifikator', compact('pending_documents'));
    }

    private function keuanganDashboard()
    {
        $pending_payments = Payment::where('status', 'paid')->with('registration')->get();
        $verified_payments = Payment::where('status', 'verified')->count();
        $total_revenue = Payment::where('status', 'verified')->sum('amount');
        
        return view('dashboard.keuangan', compact('pending_payments', 'verified_payments', 'total_revenue'));
    }

    private function kepalaDashboard()
    {
        $stats = [
            'total_registrations' => Registration::count(),
            'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
            'acceptance_rate' => Registration::where('status', 'accepted')->count() / max(Registration::count(), 1) * 100,
            'monthly_trend' => Registration::selectRaw('strftime("%m", created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray()
        ];
        
        return view('dashboard.kepala', compact('stats'));
    }
}